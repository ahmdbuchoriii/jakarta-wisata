<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Rekening Bank Penerima Pembayaran
    |--------------------------------------------------------------------------
    | Isi konfigurasi ini melalui file .env.
    | Jangan pernah menulis nomor rekening asli langsung di sini.
    */
    'bank_name'      => env('BANK_NAME', 'Bank BCA'),
    'account_number' => env('BANK_ACCOUNT_NUMBER', '8277228177'),
    'account_holder' => env('BANK_ACCOUNT_HOLDER', 'Jakarta Wisata Official'),
];
