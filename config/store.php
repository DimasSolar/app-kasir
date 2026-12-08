<?php

/*
|--------------------------------------------------------------------------
| Store / receipt settings
|--------------------------------------------------------------------------
| Printed at the top and bottom of every receipt. Override in .env.
| STORE_PAPER_WIDTH is the thermal paper width in mm (58 or 80).
*/
return [
    'name' => env('STORE_NAME', 'App Kasir'),
    'address' => env('STORE_ADDRESS', ''),
    'phone' => env('STORE_PHONE', ''),
    'footer' => env('STORE_RECEIPT_FOOTER', 'Terima kasih atas kunjungan Anda'),
    'paper_width' => (int) env('STORE_PAPER_WIDTH', 80),
    'timezone' => env('STORE_TIMEZONE', 'Asia/Jakarta'),
];
