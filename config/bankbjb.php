<?php

return [
    'enabled' => env('BANK_BJB_ENABLED', false),
    'base_url' => env('BANK_BJB_BASE_URL'),
    'client_id' => env('BANK_BJB_CLIENT_ID'),
    'client_secret' => env('BANK_BJB_CLIENT_SECRET'),
    'timeout' => env('BANK_BJB_TIMEOUT', 10),
];
