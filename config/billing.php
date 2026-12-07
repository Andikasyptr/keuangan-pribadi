<?php

return [
    'price' => 35000,   // Rupiah
    'months' => 1,      // masa aktif per pembayaran
    'bank' => [
        'name' => env('BILLING_BANK_NAME', 'BCA'),
        'number' => env('BILLING_BANK_NUMBER', ''),
        'holder' => env('BILLING_BANK_HOLDER', ''),
    ],
];