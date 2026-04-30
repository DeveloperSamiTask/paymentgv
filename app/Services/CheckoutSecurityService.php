<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CheckoutSecurityService
{
    public function assertValidBridgeSignature(Request $request, int $orderId): void
    {
        $secret = (string) config('payment_security.bridge_secret', '');

        if ($secret === '') {
            return;
        }

        $timestamp = (int) $request->query('ts', 0);
        $signature = (string) $request->query('sig', '');
        $ttl = (int) config('payment_security.bridge_ttl', 900);

        abort_if($timestamp <= 0 || $signature === '', 403, 'La firma del checkout no fue enviada.');
        abort_if(abs(now()->timestamp - $timestamp) > $ttl, 403, 'La firma del checkout expiro.');

        $expected = hash_hmac('sha256', $this->bridgePayload($orderId, $timestamp), $secret);

        abort_unless(hash_equals($expected, $signature), 403, 'La firma del checkout es invalida.');
    }

    public function issueCheckoutState(int $orderId, string $purchaseNumber, string $amount, string $sessionKey): string
    {
        $state = Str::random(40);

        $this->cacheStore()->put(
            $this->stateKey($orderId, $state),
            [
                'purchase_number' => $purchaseNumber,
                'amount' => $amount,
                'session_hash' => hash('sha256', $sessionKey),
                'issued_at' => now()->toIso8601String(),
            ],
            now()->addSeconds((int) config('payment_security.state_ttl', 1200))
        );

        return $state;
    }

    public function consumeCheckoutState(Request $request, int $orderId): array
    {
        $state = (string) ($request->query('state', $request->input('state', '')));

        abort_if($state === '', 403, 'No se recibio el estado del checkout.');

        $payload = $this->cacheStore()->pull($this->stateKey($orderId, $state));

        abort_if(! is_array($payload), 403, 'El checkout expiro o ya fue utilizado.');

        return $payload;
    }

    protected function bridgePayload(int $orderId, int $timestamp): string
    {
        return $orderId . '|' . $timestamp;
    }

    protected function stateKey(int $orderId, string $state): string
    {
        return 'visanet:checkout:' . $orderId . ':' . $state;
    }

    protected function cacheStore()
    {
        return Cache::store(config('payment_security.state_store', 'file'));
    }
}
