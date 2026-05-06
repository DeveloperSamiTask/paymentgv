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
    <li>Es indispensable presentar el DNI en físico de cada beneficiario junto a su respectiva entrada en el ingreso al parque.</li>
    <li>La entrada al parque, se debe cargar a un dispositivo inteligente (pulsera o tarjeta) para poder disfrutar de una tecnologia sin contacto y todos sus beneficios. El precio del dispositivo inteligente no está incluido en el precio de entrada.</li>
    <li>El dispositivo inteligente solo se comprara una vez. En el, podras agregar saldo y adquirir lo que desees en todos los puntos de venta dentro del parque. Podras cargar entradas para futuras visitas y tambien, sera la llave digital para el alquiler de los lockers si asi lo deseas. Tendrás tu historial de acceso a juegos y compras, es un dispositivo completamente personalizado.</li>
    <li>El dispositivo inteligente es intransferible, personal e indispensable durante tu estadía en el parque.</li>
    <li>La entrada incluye el ingreso a los juegos mecanicos, tours de animales silvestres, area de granja, dinosaurios y zona acuatica (solo en las fechas publicadas en nuestras plataformas digitales). Podras ingresar a los juegos las veces que desees. Toma en cuenta que los juegos tienen horarios, rangos de estaturas y funcionan en base a la guia de seguridad. No incluye los juegos feriales, donde se concursa por un premio. Niños a partir de los 80 cm de estatura deberan adquirir su entrada.</li>
    <li>Para ingresar a los juegos, deberas escanear tu pulsera en el ingreso del mismo. Tambien, la podras utilizar para abrir y cerrar tu locker si decides alquilarlo. Si pierdes el dispositivo inteligente, deberas adquirir uno nuevo, ya que no podras acceder a los beneficios del parque sin tu pulsera/tarjeta.</li>
    <li>Niños por debajo de los 80 cm (medida con calzado) de estatura podran ingresar al parque sin dispositivo inteligente y tendran acceso al area de granja, tours de animales silvestres, dinosaurios y zona acuatica (en las fechas determinadas) acompañados de un adulto con dispositivo inteligente. Si desea que el niño participe de los juegos, debera adquirir su dispositivo inteligente. Dale clic a este enlace para ver los juegos que le brindaran acceso ilimitado al niño de acuerdo a su estatura: http://www.lagranjavilla.com/atracciones/ . Si el niño no porta la pulsera/tarjeta, no tendra acceso a los juegos.</li>
    <li>La entrada tiene validez solo por el dia de su visita. Si la persona se retira de las instalaciones no podra reingresar. El dispositivo inteligente se podra utilizar en varias visitas si se recarga adecuadamente.</li>
    <li>Respeta las normativas del estacionamiento. Por seguridad, sigue las indicaciones del personal encargado, quien orientara la ubicacion de su vehiculo segun la hora de llegada.</li>
    <li>El personal realizara una inspeccion de todas las mochilas y bolsos que ingresen al parque, esto nos garantiza un día completamente seguro para todos.</li>
    <li>Por seguridad, no esta permitido el ingreso de alimentos, bebidas, mascotas, armas, pelotas, globos, inflables, coolers, cigarros, instrumentos musicales, palos selfie, tripode, flotadores, tapetes, juegos de propulsión a chorro o pistolas de agua o juguetes que puedan comprometer algun riesgo, silbatos, trompetas, megafonos, objetos que emitan sonido, triciclos, bicicletas, scooters, skates, patinetas, patines, carritos, fosforos, objetos que generen fuego, tijeras, navajas, cuchillos u otros objetos punzo cortantes ni envases de vidrio al parque.</li>
    <li>Una vez que el visitante ingresa a nuestras instalaciones, La Granja Villa se hace responsable de su seguridad dentro de nuestras instalaciones. En el siguiente link podras encontrar nuestro protocolo: http://lagranjavilla.com/protocolos/mod1/index.php donde se indica que La Granja Villa se responsabiliza de los productos alimenticios que se elaboran y ofrecen, mas no podemos responsabilizarnos de los alimentos que proceden de fuera, sobre los cuales no conocemos su preparacion ni preservacion.</li>
    <li>En el caso del agua, esta permitido ingresar 1 botella plastica SELLADA maximo de 1 litro por persona. En el caso de papillas, leche en polvo, formula y termos de agua hervida que NO contengan vidrio en su interior (hasta maximo 750 ml), ingresan directamente. En el caso de que estos alimentos vengan en contenedores o termos de vidrio y refrigerios que contengan dietas especiales, podran ingresar siempre y cuando se active protocolo requerido en la oficina de RRPP, segun lo indicamos en: http://lagranjavilla.com/protocolos/mod3/index.php</li>
    <li>Por su seguridad y la de otros visitantes, conforme a las recomendaciones para la prevencion y cuidado de la salud dentro de nuestras instalaciones, el ingreso de los visitantes que demuestren signos de una enfermedad eruptiva o infectocontagiosa se encuentra restringido.</li>
    <li>Es muy importante respetar las normas de seguridad que indica el operador de cada juego.</li>
    <li>Por la privacidad de terceras personas, no se permiten las fotografias o grabaciones a visitantes que no sean de nuestro circulo amical o familiar.</li>
    <li>Durante su visita, solo podra ingresar una vez a la Mansion Embrujada, siempre que supere el 1.20 m de estatura.</li>
    <li>No esta permitido subir a los juegos con articulos que puedan desprenderse del usuario, ya que puede poner en riesgo la operatividad y la seguridad del juego y los visitantes. No se permiten los objetos como: carteras, canguros, gorras, mochilas, lentes, etc.</li>
    <li>Por seguridad, en el juego del Disco Nazca, no se permite el ingreso con sandalias que no tengan correas reajustables, evitando que puedan salir disparadas y caigan en el riel de transito del juego. En el quiosco mas cercano, se venden sujetadores que puedes colocar en tus sandalias si asi lo deseas.</li>
    <li>El horario de atencion es de 10 a.m. a 6 p.m. en la mayoria de los juegos. Solo en el caso de: <br />
                        a) Black Hole, Rio Granjero y Cuy Loco, estaran operativos en los siguientes horarios: - Lunes a Viernes de 12:30 p.m. a 2:30 p.m. y de 4:00 p.m. a 5:30 p.m. ; - Sabados, Domingos y Feriados de 12:30 p.m. a 5:30 p.m. de corrido.<br />
                        b) Vikingo, Disco Nazca, Tagadisco, Mansion Embrujada y La Torre, estaran operativos de: - Lunes a Domingo de 12:30 p.m. a 06:00 p.m.</li>
    <li>El ingreso a los recintos de animales debe realizarse con serenidad y sin presion de los padres. No se recomienda obligar a los niños a ingresar, ya que los gritos y el llanto perturban a los animales, quienes podrian realizar conductas inadecuadas ante el estres ocasionado por el ruido.</li>
    <li>Los animales solo se deben alimentar con una dieta especial y balanceada, de acuerdo a su especie y caracteristicas. El alimento que se otorga para la interaccion esta racionado y preparado para ofrecer la mejor experiencia al visitante sin perjuicio del animal. No se permite ofrecer alimentos a los animales que no sea proporcionado por nuestros especialistas y adquirido dentro del parque, ya que pueden atentar contra su bienestar y salud.</li>
    <li>No se permite alterar la tranquilidad o manipular a los animales que se encuentran libres. Es importante seguir las indicaciones de los profesionales a cargo./li>
    <li>En temporada de verano (fechas publicadas en nuestras plataformas digitales), se ofrece el servicio de la zona acuatica, donde contamos con agua saludable certificada por DIGESA. Para mantener este estandar de calidad, antes de ingresar a las piscinas, los visitantes deben ducharse e ingresar solo con ropa de baño lycra o impermeable, indicado por la DS 007-2003-SA del 03 de abril del 2003 – DISA "El ingreso a la zona de piscinas es unicamente con ropa de baño". La ropa interior, polos y shorts (de deporte o algodon), no son ropa de baño, por lo que no se permitira el ingreso a las piscinas con dicho material.</li>
    <li>Si deseas ingresar al parque y tienes entre 13 y 17 años, necesitas una carta de responsabilidad y autorización firmada por tus padres o apoderados. Esta carta se firma en Relaciones Publicas, en el ingreso a La Granja Villa. Puedes encontrar mas detalles aquí: http://lagranjavilla.com/protocolos/mod2/index.php. Por seguridad, los menores de edad unicamente ingresaran a la zona acuatica acompañados de un adulto responsable. De lo contrario, no se permitira el ingreso.</li>
    <li>Recomendamos la aplicación de protector solar para evitar las insolaciones, sobre todo en temporada de verano. Tambien se recomienda el uso de repelente.</li>
    <li>La Granja Villa no se hace responsable por los cambios climaticos que puedan presentarse diariamente.</li>
    <li>Para realizar cualquier pago con tarjeta de credito es indispensable presentar su DNI. En el caso de ser extranjero, debe presentar su pasaporte o carnet de extranjeria</li>
    <li>Sobre el uso de los lockers: El costo del servicio es de S/2.00 la hora y S/10.00 por 6 horas. La Granja Villa no se responsabiliza por perdidas o robos de objetos dejados dentro de los lockers, por lo que no se recomienda dejar dinero ni objetos de valor. Se debe verificar que el casillero se encuentre cerrado en su totalidad. Por favor, siga las instrucciones que aparecen en la zona de los lockers. Por otro lado, si tuvieras algo que no se permite ingresar, podras utilizar los lockers de la entrada por el precio de S/.1.00</li>
    <li>No se permite la venta de ningun tipo de mercaderia dentro de las instalaciones de La Granja Villa</li>
    <li>ESTE CUPON ES VALIDO SOLO PARA LA FECHA Y USUARIO REGISTRADO. SOLO PUEDE CAMBIAR</li>
    <li>LA FECHA Y USUARIO DEL CUPON SI ADQUIRIO EL SEGURO (S/5.00 POR CUPON) DURANTE EL PROCESO DE COMPRA WEB. NO SE REALIZA DEVOLUCION DE DINERO. LOS CAMBIOS DE FECHA NO SON VALIDOS PARA DIAS DE EXCLUSIVIDAD POR EVENTOS CORPORATIVOS.</li>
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
