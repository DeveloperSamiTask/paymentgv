<?php

return [
    'bridge_secret' => env('PAYMENT_BRIDGE_SECRET'),
    'bridge_ttl' => (int) env('PAYMENT_BRIDGE_TTL', 900),
    'state_store' => env('PAYMENT_STATE_STORE', 'file'),
    'state_ttl' => (int) env('PAYMENT_STATE_TTL', 1200),
];
