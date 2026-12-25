<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin akun
    |--------------------------------------------------------------------------
    |
    | Kredensial akun admin default yang dibuat melalui seeder.
    | Nilai diambil dari variabel lingkungan `ADMIN_EMAIL` dan
    | `ADMIN_PASSWORD`.
    |
    */

    'email' => env('ADMIN_EMAIL', 'admin@isb.ac.id'),

    'password' => env('ADMIN_PASSWORD', 'rahasia123'),

];
