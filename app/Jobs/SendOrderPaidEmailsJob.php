<?php

namespace App\Jobs;

use App\Mail\OrderPaidSummaryMail;
use App\Models\Cart;
use App\Models\Cliente;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderPaidEmailsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $uniqueFor = 1800;

    public function __construct(
        public int $orderId,
        public int $cartId,
        public ?int $clientId = null
    ) {
        $this->onQueue('payments');
    }

    public function uniqueId(): string
    {
        return 'paid-order-email:' . $this->orderId . ':' . $this->cartId;
    }

    public function handle(): void
    {
        Log::info('Iniciando procesamiento del job de correo de pedido pagado.', [
            'order_id' => $this->orderId,
            'cart_id' => $this->cartId,
            'client_id' => $this->clientId,
            'queue' => $this->queue,
            'connection' => config('queue.default'),
        ]);

        $order = Order::query()
            ->with(['details.ticket'])
            ->find($this->orderId);

        $cart = Cart::query()
            ->with(['details.ticket'])
            ->find($this->cartId);

        $client = $this->clientId ? Cliente::query()->find($this->clientId) : null;

        if (! $order || ! $cart) {
            Log::warning('No se enviaron correos porque falta la orden o el cart.', [
                'order_id' => $this->orderId,
                'cart_id' => $this->cartId,
            ]);

            return;
        }

        $email = $client?->sClieMail;

        if (! $email) {
            Log::warning('No se encontro correo del cliente para el envio de confirmacion.', [
                'order_id' => $this->orderId,
                'cart_id' => $this->cartId,
                'client_id' => $this->clientId,
            ]);

            return;
        }

        $bcc = collect(explode(',', (string) env('PAYMENT_NOTIFICATION_BCC')))
            ->map(fn ($value) => trim($value))
            ->filter()
            ->values()
            ->all();

        Mail::to($email)
            ->bcc($bcc)
            ->send(new OrderPaidSummaryMail($order, $cart, $client));

        Log::info('El job de correo de pedido pagado finalizo correctamente.', [
            'order_id' => $this->orderId,
            'cart_id' => $this->cartId,
            'client_id' => $this->clientId,
            'email' => $email,
            'bcc' => $bcc,
            'mailer' => config('mail.default'),
        ]);
    }
}
