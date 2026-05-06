<?php

namespace App\Mail;

use App\Models\Cart;
use App\Models\Cliente;
use App\Models\Order;
use App\Support\OrderTicketPresenter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPaidSummaryMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    protected ?array $detailRowsCache = null;

    public function __construct(
        public Order $order,
        public Cart $cart,
        public ?Cliente $client
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmacion de Compra - La Granja Villa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-paid-summary',
            with: [
                'customerName' => OrderTicketPresenter::customerName($this->order, $this->client),
                'reservationCode' => $this->cart->varCartCreserva ?: $this->order->varCartCreserva,
                'venueLabel' => OrderTicketPresenter::venueLabel($this->cart->intCartSede),
                'paymentLabel' => OrderTicketPresenter::paymentLabel($this->cart->intCartTpago),
                'purchaseDate' => OrderTicketPresenter::purchaseDate($this->cart->dateCartFreg),
                'detailRows' => $this->detailRows(),
                'ticketTerms' => OrderTicketPresenter::ticketTerms($this->detailRows()),
            ],
        );
    }

    public function attachments(): array
    {
        return collect($this->detailRows())
            ->filter(fn(array $detail) => $detail['is_ticket'])
            ->map(fn(array $detail) => Attachment::fromData(
                fn() => $this->ticketPdf($detail),
                $this->ticketFilename($detail)
            )->withMime('application/pdf'))
            ->values()
            ->all();
    }

    protected function detailRows(): array
    {
        if ($this->detailRowsCache !== null) {
            return $this->detailRowsCache;
        }

        return $this->detailRowsCache = OrderTicketPresenter::detailRows($this->cart);
    }

    protected function ticketPdf(array $detail): string
    {
        return Pdf::setOption([
            'isRemoteEnabled' => true
        ])->loadView('pdfs.ticket', [
            'order' => $this->order,
            'cart' => $this->cart,
            'client' => $this->client,
            'customerName' => OrderTicketPresenter::customerName($this->order, $this->client),
            'venueLabel' => OrderTicketPresenter::venueLabel($this->cart->intCartSede),
            'detail' => $detail,
        ])->output();
    }

    protected function ticketFilename(array $detail): string
    {
        return 'ticket-' . $detail['detail_id'] . '.pdf';
    }
}
