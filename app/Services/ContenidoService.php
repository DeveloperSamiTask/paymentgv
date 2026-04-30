<?php

namespace App\Services;

use App\Jobs\SendOrderPaidEmailsJob;
use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Cliente;
use App\Models\LogVisa;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContenidoService
{
    public function processApprovedOrder(Order $order, ?Cliente $client, array $authorization): array
    {
        $existingCart = Cart::query()
            ->where('intClienteId', $order->intClienteId)
            ->where('varCartCreserva', $order->varCartCreserva)
            ->where('decCartTotal', $order->decCartTotal)
            ->where('intCartSt', 2)
            ->first();

        if ($existingCart) {
            Log::info('Se omitio el encolado del correo porque el pedido ya habia sido procesado.', [
                'order_id' => (int) $order->intCartId,
                'existing_cart_id' => (int) $existingCart->intCartId,
                'client_id' => (int) $order->intClienteId,
                'reservation_code' => $order->varCartCreserva,
            ]);

            $this->logOutcome($order, 'Pago aprobado reutilizado', (string) $existingCart->intCartId, $authorization);

            return [
                'status' => 'existing',
                'cart' => $existingCart,
                'emails_queued' => false,
                'email_status' => 'skipped_existing_cart',
            ];
        }

        $cart = new Cart();
        $cart->intClienteId = $order->intClienteId;
        $cart->varCartTitulo = $order->varCartTitulo;
        $cart->intCartCant = $order->intCartCant;
        $cart->decCartStotal = $order->decCartStotal;
        $cart->decCartIgv = $order->decCartIgv;
        $cart->decCartTotal = $order->decCartTotal;
        $cart->varCartCreserva = $order->varCartCreserva;
        $cart->dateCartFreg = now()->format('Y-m-d H:i:s');
        $cart->intCartTpago = $order->intCartTpago;
        $cart->intCartSede = $order->intCartSede;
        $cart->intCartTdoc = $order->intCartTdoc;
        $cart->varCartRsocial = $order->varCartRsocial;
        $cart->charCartRuc = $order->charCartRuc;
        $cart->varCartDirec = $order->varCartDirec;
        $cart->intCartSt = 2;
        $cart->coupon = $order->coupon;
        $cart->type_doc = $order->type_doc;
        $cart->number_doc = $order->number_doc;
        $cart->save();

        foreach ($order->details as $detail) {
            $cartDetail = new CartDetail();
            $cartDetail->intCartId = $cart->intCartId;
            $cartDetail->intBoletoId = $detail->intBoletoId;
            $cartDetail->cliente_cClieCode = $detail->cliente_cClieCode;
            $cartDetail->cliente_IdLocal = $detail->cliente_IdLocal;
            $cartDetail->varCartdetNboleto = $detail->varCartdetNboleto;
            $cartDetail->dateCartdetFreg = $detail->dateCartdetFreg;
            $cartDetail->decCartdetPu = $detail->decCartdetPu;
            $cartDetail->intCartdetCant = $detail->intCartdetCant;
            $cartDetail->decCartdetStotal = $detail->decCartdetStotal;
            $cartDetail->varCartdetApemat = $detail->varCartdetApemat;
            $cartDetail->varCartdetApepat = $detail->varCartdetApepat;
            $cartDetail->varCartdetNombres = $detail->varCartdetNombres;
            $cartDetail->charCartdetDni = $detail->charCartdetDni;
            $cartDetail->varCartdetTelefono = $detail->varCartdetTelefono;
            $cartDetail->varCartdetseguro = $detail->varCartdetseguro;
            $cartDetail->charCartdetTipo = $detail->charCartdetTipo;
            $cartDetail->intCartdetSt = 1;
            $cartDetail->deviceCart = $detail->getAttribute('deviceCartOrder');
            $cartDetail->shiftCart = $detail->getAttribute('shiftCartOrder');
            $cartDetail->coupon = $detail->coupon;
            $cartDetail->save();
        }

        $this->logOutcome($order, 'Pago aprobado procesado', (string) $cart->intCartId, $authorization);

        SendOrderPaidEmailsJob::dispatch(
            (int) $order->intCartId,
            (int) $cart->intCartId,
            $client?->cClieCode ? (int) $client->cClieCode : null
        );

        Log::info('Se encolo el job de correo de confirmacion del pedido.', [
            'order_id' => (int) $order->intCartId,
            'cart_id' => (int) $cart->intCartId,
            'client_id' => $client?->cClieCode ? (int) $client->cClieCode : null,
            'queue_connection' => config('queue.default'),
            'queue_name' => 'payments',
        ]);

        return [
            'status' => 'created',
            'cart' => $cart,
            'client' => $client,
            'emails_queued' => true,
            'email_status' => 'queued',
        ];
    }

    public function logFailedAuthorization(Order $order, array $authorization, ?string $errorMessage = null): void
    {
        $message = [
            'status' => 'failed',
            'action_code' => data_get($authorization, 'dataMap.ACTION_CODE') ?? data_get($authorization, 'data.ACTION_CODE'),
            'action_description' => data_get($authorization, 'dataMap.ACTION_DESCRIPTION') ?? data_get($authorization, 'data.ACTION_DESCRIPTION'),
            'error' => $errorMessage,
            'payload' => $authorization,
        ];

        $this->logOutcome($order, json_encode($message, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), null, $authorization);
    }

    protected function logOutcome(Order $order, string $message, ?string $eticket, array $authorization): void
    {
        try {
            $log = new LogVisa();
            $log->idorder = (string) $order->intCartId;
            $log->eticket = $eticket;
            $log->mensaje = $message;
            $log->fecha = now()->format('Y-m-d H:i:s');
            $log->save();
        } catch (Throwable $exception) {
            Log::error('No se pudo registrar logvisa', [
                'order_id' => $order->intCartId,
                'message' => $message,
                'exception' => $exception->getMessage(),
                'payload' => $authorization,
            ]);
        }
    }
}
