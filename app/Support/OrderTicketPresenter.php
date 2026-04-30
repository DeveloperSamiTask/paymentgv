<?php

namespace App\Support;

use App\Models\Cart;
use App\Models\Cliente;
use App\Models\Order;
use Carbon\Carbon;

class OrderTicketPresenter
{
    public static function customerName(Order $order, ?Cliente $client): string
    {
        return trim(($client?->sClieApel ?? '') . ' ' . ($client?->sClieName ?? ''))
            ?: (string) $order->varCartTitulo;
    }

    public static function venueLabel(?int $value): string
    {
        return match ((int) $value) {
            1 => 'Granja Villa Sur',
            2 => 'Granja Villa Norte',
            default => 'Sede no disponible',
        };
    }

    public static function paymentLabel(?int $value): string
    {
        return match ((int) $value) {
            1 => 'Deposito',
            2 => 'Visa',
            default => 'No disponible',
        };
    }

    public static function purchaseDate(?string $value): string
    {
        return self::formatDateTime($value);
    }

    public static function detailRows(Cart $cart): array
    {
        return $cart->details
            ->map(function ($detail, int $index) {
                $visitDate = self::formatDate($detail->dateCartdetFreg);
                $ticketTitle = $detail->ticket?->varBoletoTitulo ?: 'Membresia Granja Villa';
                $beneficiary = trim(
                    ($detail->varCartdetApepat ?? '') . ' ' .
                    ($detail->varCartdetApemat ?? '') . ' ' .
                    ($detail->varCartdetNombres ?? '')
                );

                return [
                    'index' => $index + 1,
                    'detail_id' => (int) $detail->intCartdetId,
                    'visit_date' => $visitDate,
                    'ticket_title' => $ticketTitle,
                    'ticket_name' => $detail->ticket?->varBoletoNombre,
                    'beneficiary' => $beneficiary ?: 'No disponible',
                    'dni' => $detail->charCartdetDni ?: null,
                    'device' => self::deviceLabel($detail->deviceCart),
                    'shift' => self::shiftLabel($detail->shiftCart, $visitDate),
                    'amount' => number_format((float) $detail->decCartdetStotal, 2, '.', ''),
                    'price' => number_format((float) $detail->decCartdetPu, 2, '.', ''),
                    'terms_html' => self::termsForTicket($ticketTitle),
                    'is_ticket' => ($detail->charCartdetTipo ?? null) === 'T',
                ];
            })
            ->values()
            ->all();
    }

    public static function ticketTerms(array $detailRows): array
    {
        return collect($detailRows)
            ->pluck('terms_html', 'ticket_title')
            ->unique()
            ->map(fn ($terms, $title) => [
                'ticket_title' => $title,
                'terms_html' => $terms,
            ])
            ->values()
            ->all();
    }

    public static function formatDate(?string $value): string
    {
        if (! $value) {
            return 'No disponible';
        }

        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable) {
            return $value;
        }
    }

    public static function formatDateTime(?string $value): string
    {
        if (! $value) {
            return 'No disponible';
        }

        try {
            return Carbon::parse($value)->format('d/m/Y H:i');
        } catch (\Throwable) {
            return $value;
        }
    }

    public static function deviceLabel(?string $value): string
    {
        return match ($value) {
            'Tarjeta' => 'Tarjeta',
            'Portatarjeta' => 'Tarjeta + Langer',
            'Pulserasilicona' => 'Pulsera Silicona',
            'Pulserafashion' => 'Pulsera Silicona Ajustable',
            'Seleccione', null, '' => 'Sin dispositivo',
            default => (string) $value,
        };
    }

    public static function shiftLabel(?string $value, string $visitDate): string
    {
        if ($visitDate === '15/12/2024') {
            return '1:00 PM hasta 6:00 PM';
        }

        return match ((string) $value) {
            '1' => 'Turno Completo',
            '2' => 'After School',
            default => 'Sin turno',
        };
    }

    public static function termsForTicket(string $ticketTitle): string
    {
        return match ($ticketTitle) {
            'ENTRADA DINAMICA' => self::generalTerms(),
            'ENTRADA TERROR' => self::terrorFullTerms(),
            default => self::terrorLightTerms(),
        };
    }

    protected static function generalTerms(): string
    {
        return <<<'HTML'
<ol style="margin:0; padding-left:18px;">
    <li>Presenta el DNI fisico de cada beneficiario junto con su entrada en el ingreso al parque.</li>
    <li>La entrada debe cargarse en un dispositivo inteligente. El costo del dispositivo no esta incluido en la entrada.</li>
    <li>El dispositivo inteligente es personal, intransferible e indispensable durante tu estadia.</li>
    <li>La entrada incluye atracciones segun horarios, estaturas y guias de seguridad del parque.</li>
    <li>La entrada es valida solo para la fecha de visita registrada y no aplica devolucion de dinero.</li>
</ol>
HTML;
    }

    protected static function terrorLightTerms(): string
    {
        return <<<'HTML'
<ol style="margin:0; padding-left:18px;">
    <li>Presenta DNI y verifica la edad minima segun la atraccion del festival.</li>
    <li>El evento opera de 7:00 p.m. a 11:00 p.m. y los ciclos concluyen a las 10:45 p.m.</li>
    <li>La pulsera es indispensable e intransferible para acceder a los beneficios del festival.</li>
    <li>La entrada Light no incluye ingreso a las cinco casas de terror extremas.</li>
    <li>No esta permitido ingresar con objetos restringidos, disfraces ni hacer streaming en casas extremas.</li>
</ol>
HTML;
    }

    protected static function terrorFullTerms(): string
    {
        return <<<'HTML'
<ol style="margin:0; padding-left:18px;">
    <li>Presenta DNI y verifica la edad minima segun la atraccion del festival.</li>
    <li>El evento opera de 7:00 p.m. a 11:00 p.m. y los ciclos concluyen a las 10:45 p.m.</li>
    <li>La pulsera es indispensable e intransferible para acceder a los beneficios del festival.</li>
    <li>La entrada permite un ingreso a las casas de terror extremas durante la visita.</li>
    <li>No esta permitido ingresar con objetos restringidos, disfraces ni hacer streaming en casas extremas.</li>
</ol>
HTML;
    }
}
