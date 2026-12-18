<?php

return [
    'name' => env('APP_NAME', 'SiberSmart AI'), 'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false), 'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'Asia/Jakarta', 'locale' => 'id', 'fallback_locale' => 'id', 'faker_locale' => 'id_ID',
    'cipher' => 'AES-256-CBC', 'key' => env('APP_KEY'),
    'previous_keys' => [], 'maintenance' => ['driver' => 'file'],
];
