<?php

return [
    'merchant_id'        => env('MIDTRANS_MERCHANT_ID'),
    'client_key'         => env('MIDTRANS_CLIENT_KEY'),
    'server_key'         => env('MIDTRANS_SERVER_KEY'),
    'is_production'      => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    // Opsional: URL webhook khusus untuk testing lokal (mis. URL ngrok), tanpa mengubah dashboard Midtrans.
    'override_notif_url' => env('MIDTRANS_OVERRIDE_NOTIF_URL'),
];
