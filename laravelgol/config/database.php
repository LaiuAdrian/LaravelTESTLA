<?php

use Illuminate\Support\Str;

return [

    'default' => env('DB_CONNECTION', 'mysql_main'),

    'connections' => [

        'mysql_main' => [
            'driver' => 'mysql',
            'host' => env('DB_MAIN_HOST','127.0.0.1'),
            'port' => env('DB_MAIN_PORT','3306'),
            'database' => env('DB_MAIN_DATABASE','main_clienti'),
            'username' => env('DB_MAIN_USERNAME','root'),
            'password' => env('DB_MAIN_PASSWORD',''),
            'charset'=>'utf8mb4',
            'collation'=>'utf8mb4_unicode_ci',
            'prefix'=>'',
            'prefix_indexes'=>true,
            'strict'=>true,
            'engine'=>null,
        ],

        'mysql_shared' => [
            'driver' => 'mysql',
            'host' => env('DB_SHARED_HOST','127.0.0.1'),
            'port' => env('DB_SHARED_PORT','3306'),
            'database' => env('DB_SHARED_DATABASE','shared_clienti'),
            'username' => env('DB_SHARED_USERNAME','root'),
            'password' => env('DB_SHARED_PASSWORD',''),
            'charset'=>'utf8mb4',
            'collation'=>'utf8mb4_unicode_ci',
            'prefix'=>'',
            'prefix_indexes'=>true,
            'strict'=>true,
            'engine'=>null,
        ],

        'mysql_client_1' => [
            'driver' => 'mysql',
            'host' => env('DB_CLIENT_1_HOST','127.0.0.1'),
            'port' => env('DB_CLIENT_1_PORT','3306'),
            'database' => env('DB_CLIENT_1_DATABASE','client_1'),
            'username' => env('DB_CLIENT_1_USERNAME','root'),
            'password' => env('DB_CLIENT_1_PASSWORD',''),
            'charset'=>'utf8mb4',
            'collation'=>'utf8mb4_unicode_ci',
            'prefix'=>'',
            'prefix_indexes'=>true,
            'strict'=>true,
            'engine'=>null,
        ],

        'mysql_client_2' => [
            'driver' => 'mysql',
            'host' => env('DB_CLIENT_2_HOST','127.0.0.1'),
            'port' => env('DB_CLIENT_2_PORT','3306'),
            'database' => env('DB_CLIENT_2_DATABASE','client_2'),
            'username' => env('DB_CLIENT_2_USERNAME','root'),
            'password' => env('DB_CLIENT_2_PASSWORD',''),
            'charset'=>'utf8mb4',
            'collation'=>'utf8mb4_unicode_ci',
            'prefix'=>'',
            'prefix_indexes'=>true,
            'strict'=>true,
            'engine'=>null,
        ],
    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

];