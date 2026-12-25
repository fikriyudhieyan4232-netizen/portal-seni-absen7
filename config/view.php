<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Paths
    |--------------------------------------------------------------------------
    |
    | Here you may specify the locations of the views that should be loaded by
    | your application. Typically, all of your application's views are stored
    | in the "resources/views" directory, but you may customize this as you
    | wish. The paths should be actual directories on the filesystem.
    |
    */

    'paths' => [
        realpath(__DIR__.'/../resources/views') ?? base_path('resources/views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This option determines where the compiled views will be stored. On
    | platforms with a read-only application filesystem (such as Vercel),
    | this should point to a writable location such as /tmp.
    |
    */

    'compiled' => env('VIEW_COMPILED_PATH', '/tmp/laravel/framework/views'),

];
