<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $db_status = [];

    // MAIN
    try {
        $clients = DB::connection('mysql_main')->table('clients')->get();

        $db_status['Main Clienti'] = [
            'status' => true,
            'data' => $clients
        ];
    } catch (\Exception $e) {
        $db_status['Main Clienti'] = [
            'status' => false,
            'data' => []
        ];
    }

    // SHARED
    try {
        $db_status['Shared Clienti'] = [
            'status' => true,
            'companies' => DB::connection('mysql_shared')->table('companies')->get(),
            'invoices' => DB::connection('mysql_shared')->table('invoices')->get()
        ];
    } catch (\Exception $e) {
        $db_status['Shared Clienti'] = ['status' => false];
    }

    // CLIENT 1
    try {
        $db_status['Client 1'] = [
            'status' => true,
            'companies' => DB::connection('mysql_client_1')->table('companies')->get(),
            'invoices' => DB::connection('mysql_client_1')->table('invoices')->get()
        ];
    } catch (\Exception $e) {
        $db_status['Client 1'] = ['status' => false];
    }

    // CLIENT 2
    try {
        $db_status['Client 2'] = [
            'status' => true,
            'companies' => DB::connection('mysql_client_2')->table('companies')->get(),
            'invoices' => DB::connection('mysql_client_2')->table('invoices')->get()
        ];
    } catch (\Exception $e) {
        $db_status['Client 2'] = ['status' => false];
    }

    return view('app', compact('db_status'));
});