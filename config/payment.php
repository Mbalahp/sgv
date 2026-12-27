<?php

// Estas opções determinam se o checkout pode oferecer pagamento online.
return [
    'online_enabled' => env('PAYMENT_ONLINE_ENABLED', false),
    'provider' => env('PAYMENT_PROVIDER'),
    'provider_name' => env('PAYMENT_PROVIDER_NAME'),
];
