<?php
return [
    'public_key' => env('TABBY_PUBLIC_KEY'),
    'secret_key' => env('TABBY_SECRET_KEY'),
    'merchant_code' => env('TABBY_MERCHANT_CODE'),
    'verify_ssl' => env('TABBY_VERIFY_SSL', true),
];
