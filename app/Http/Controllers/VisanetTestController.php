<?php

namespace App\Http\Controllers;

use App\Helpers\PaymentHelper;
use App\Models\Cliente;
use App\Models\Order;
use App\Services\CheckoutSecurityService;
use App\Services\ContenidoService;
use App\Services\VisaNetService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class VisanetTestController extends Controller
{
    public function index()
    {
        return view('visanet.test', [
            'sessionKey' => null,
            'checkoutData' => null,
            'errorMessage' => null,
            'input' => [
                'amount' => '10.00',
                'product' => 'Producto de prueba',
                'email' => 'test@lagranjavilla.com',
            ],
        ]);
    }

    public function create(Request $request, VisaNetService $visaNetService)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'product' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
        ]);

        $errorMessage = null;
        $sessionKey = null;
        $checkoutData = null;

        try {
            $token = $visaNetService->generateToken();

            if (! $token) {
                throw new \RuntimeException('No se pudo generar el token de seguridad de Niubiz.');
            }

            $amount = number_format((float) $validated['amount'], 2, '.', '');
            $purchaseNumber = 'TEST' . now()->format('YmdHis');

            $sessionKey = $visaNetService->generateSession(
                $amount,
                $token,
                $validated['email'],
                'UNICA',
                'CLIENTE_TEST',
                '0'
            );

            if (! $sessionKey) {
                throw new \RuntimeException('Niubiz no devolvio un sessionKey valido.');
            }

            $checkoutData = [
                'amount' => $amount,
                'product' => $validated['product'],
                'email' => $validated['email'],
                'purchase_number' => $purchaseNumber,
                'merchant_id' => config('visanet.merchant_id'),
                'js_url' => config('visanet.url_js'),
            ];
        } catch (Throwable $exception) {
            report($exception);
            $errorMessage = $exception->getMessage();
        }

        return view('visanet.test', [
            'sessionKey' => $sessionKey,
            'checkoutData' => $checkoutData,
            'errorMessage' => $errorMessage,
            'input' => $validated,
        ]);
    }

    public function response(Request $request)
    {
        return view('visanet.response', [
            'payload' => $request->all(),
        ]);
    }

    public function finalizeOrder(
        int $orderId,
        Request $request,
        VisaNetService $visaNetService,
        CheckoutSecurityService $securityService,
        ContenidoService $contenidoService
    ): View
    {
        $securityService->assertValidBridgeSignature($request, $orderId);

        $request->validate([
            'transactionToken' => ['required', 'string'],
            'customerEmail' => ['nullable', 'email'],
        ]);

        $order = Order::query()
            ->with(['details.ticket'])
            ->findOrFail($orderId);

        $client = Cliente::query()->find($order->intClienteId);
        $details = $order->details;
        $amount = number_format((float) $order->decCartTotal, 2, '.', '');
        $primaryDetail = $details->first();
        $description = $primaryDetail?->ticket?->varBoletoTitulo ?? 'Compra web';
        $extraProducts = max($details->count() - 1, 0);
        $productLabel = $extraProducts > 0 ? $description . ' +' . $extraProducts . ' mas' : $description;
        $productCount = (int) ($details->sum('intCartdetCant') ?: $details->count());
        $customerName = $order->varCartTitulo ?: trim(($client?->sClieApel ?? '') . ' ' . ($client?->sClieName ?? ''));
        $statePayload = $securityService->consumeCheckoutState($request, $orderId);

        $authorization = [];
        $errorMessage = null;
        $processingResult = null;

        abort_unless(($statePayload['purchase_number'] ?? null) === (string) $order->intCartId, 403, 'El pedido del checkout no coincide.');
        abort_unless(($statePayload['amount'] ?? null) === $amount, 403, 'El monto del checkout no coincide.');

        try {
            $token = $visaNetService->generateToken();

            if (! $token) {
                throw new \RuntimeException('No se pudo generar el token de seguridad de Niubiz.');
            }

            $authorization = $visaNetService->generateAuthorization(
                $amount,
                (string) $order->intCartId,
                (string) $request->input('transactionToken'),
                $token
            );
        } catch (Throwable $exception) {
            report($exception);
            $errorMessage = $exception->getMessage();
        }

        $actionCode = $this->responseValue($authorization, 'dataMap.ACTION_CODE')
            ?? $this->responseValue($authorization, 'data.ACTION_CODE');
        $actionDescription = $this->responseValue($authorization, 'dataMap.ACTION_DESCRIPTION')
            ?? $this->responseValue($authorization, 'data.ACTION_DESCRIPTION');
        $transactionDate = $this->responseValue($authorization, 'dataMap.TRANSACTION_DATE')
            ?? $this->responseValue($authorization, 'data.TRANSACTION_DATE');
        $card = $this->responseValue($authorization, 'dataMap.CARD')
            ?? $this->responseValue($authorization, 'data.CARD');
        $brand = $this->responseValue($authorization, 'dataMap.BRAND')
            ?? $this->responseValue($authorization, 'data.BRAND');
        $approved = $actionCode === '000';
        $modalVisible = $approved && $this->shouldShowSeasonModal($details);

        if ($approved) {
            try {
                $processingResult = $contenidoService->processApprovedOrder($order, $client, $authorization);
            } catch (Throwable $exception) {
                report($exception);
                $errorMessage = $errorMessage ?: 'El pago fue aprobado, pero ocurrio un error al registrar el contenido posterior.';
            }
        } else {
            $contenidoService->logFailedAuthorization($order, $authorization, $errorMessage);
        }

        return view('visanet.response-order', [
            'order' => $order,
            'client' => $client,
            'approved' => $approved,
            'modalVisible' => $modalVisible,
            'processedCart' => $processingResult['cart'] ?? null,
            'processingStatus' => $processingResult['status'] ?? null,
            'emailsQueued' => $processingResult['emails_queued'] ?? false,
            'emailStatus' => $processingResult['email_status'] ?? null,
            'bridgeQuery' => [
                'ts' => $request->query('ts'),
                'sig' => $request->query('sig'),
            ],
            'summary' => [
                'purchase_number' => (string) $order->intCartId,
                'customer_name' => $customerName,
                'description' => $productLabel,
                'product_count' => $productCount,
                'currency_label' => 'Soles',
                'amount' => $amount,
                'transaction_date' => $this->formatTransactionDate($transactionDate),
                'card' => $card,
                'brand' => $brand,
                'amount_paid' => $this->responseValue($authorization, 'order.amount') ?? $amount,
                'currency_paid' => $this->responseValue($authorization, 'order.currency') ?? 'PEN',
            ],
            'result' => [
                'action_code' => $actionCode,
                'action_description' => $actionDescription ?: ($actionCode ? PaymentHelper::getErrorMessage($actionCode) : 'No se obtuvo respuesta de Niubiz.'),
                'error_message' => $errorMessage,
            ],
            'payload' => $authorization,
        ]);
    }

    public function checkoutByOrder(
        int $orderId,
        Request $request,
        VisaNetService $visaNetService,
        CheckoutSecurityService $securityService
    ): View
    {
        $securityService->assertValidBridgeSignature($request, $orderId);

        $order = Order::query()
            ->with(['details.ticket', 'client'])
            ->findOrFail($orderId);

        abort_if((int) $order->intCartTpago !== 2, 403, 'La orden no corresponde a pago con tarjeta.');
        abort_if((float) $order->decCartTotal <= 0, 403, 'La orden no tiene un monto valido.');

        $details = $order->details;
        $amount = number_format((float) $order->decCartTotal, 2, '.', '');
        $primaryDetail = $details->first();
        $description = $primaryDetail?->ticket?->varBoletoTitulo ?? 'Compra web';
        $extraProducts = max($details->count() - 1, 0);
        $productLabel = $extraProducts > 0 ? $description . ' +' . $extraProducts . ' mas' : $description;
        $productCount = (int) ($details->sum('intCartdetCant') ?: $details->count());
        $customerName = $order->varCartTitulo ?: trim(($order->client?->sClieApel ?? '') . ' ' . ($order->client?->sClieName ?? ''));

        $sessionKey = null;
        $errorMessage = null;

        try {
            $token = $visaNetService->generateToken();

            if (! $token) {
                throw new \RuntimeException('No se pudo generar el token de seguridad de Niubiz.');
            }

            $sessionKey = $visaNetService->generateSession(
                $amount,
                $token,
                $order->client?->sClieMail ?? 'web@lagranjavilla.com',
                'UNICA',
                (string) $order->intClienteId,
                '0'
            );

            if (! $sessionKey) {
                throw new \RuntimeException('Niubiz no devolvio un sessionKey valido para la orden.');
            }

            $checkoutState = $securityService->issueCheckoutState(
                $orderId,
                (string) $order->intCartId,
                $amount,
                $sessionKey
            );
        } catch (Throwable $exception) {
            report($exception);
            $errorMessage = $exception->getMessage();
        }

        return view('visanet.checkout-order', [
            'order' => $order,
            'details' => $details,
            'checkoutData' => [
                'amount' => $amount,
                'purchase_number' => (string) $order->intCartId,
                'customer_name' => $customerName,
                'currency_label' => 'Soles',
                'product_count' => $productCount,
                'description' => $productLabel,
                'merchant_id' => config('visanet.merchant_id'),
                'js_url' => config('visanet.url_js'),
                'state' => $checkoutState ?? null,
                'ts' => $request->query('ts'),
                'sig' => $request->query('sig'),
            ],
            'sessionKey' => $sessionKey,
            'errorMessage' => $errorMessage,
        ]);
    }

    protected function responseValue(array $payload, string $path): mixed
    {
        return data_get($payload, $path);
    }

    protected function formatTransactionDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('YmdHis', $value)->format('d/m/Y H:i:s');
        } catch (Throwable) {
            return $value;
        }
    }

    protected function shouldShowSeasonModal($details): bool
    {
        $firstDate = $details->first()?->dateCartdetFreg;

        if (! $firstDate) {
            return false;
        }

        try {
            $visitDate = Carbon::parse($firstDate);
        } catch (Throwable) {
            return false;
        }

        return $visitDate->format('m') === '04' && in_array($visitDate->format('d'), ['02', '03', '04', '05'], true);
    }
}
