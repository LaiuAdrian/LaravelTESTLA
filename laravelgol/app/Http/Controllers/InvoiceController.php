<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $db = $request->attributes->get('db_connection');

        return response()->json(
            DB::connection($db)->table('invoices')->get()
        );
    }

    public function store(Request $request)
    {
        try {
            $client = $request->attributes->get('client');
            $db = $request->attributes->get('db_connection');

            // 🔍 DEBUG
            if (!$client) {
                return response()->json(['error' => 'Client missing'], 500);
            }

            if (!$db) {
                return response()->json(['error' => 'DB connection missing'], 500);
            }

            if (!$request->company_id || !$request->amount) {
                return response()->json([
                    'error' => 'company_id and amount are required'
                ], 422);
            }

            // 💰 CREDIT LOGIC (SAFE)
            DB::connection('mysql_main')->transaction(function () use ($client) {

                $currentClient = DB::connection('mysql_main')
                    ->table('clients')
                    ->where('id', $client->id)
                    ->lockForUpdate()
                    ->first();

                if (!$currentClient) {
                    throw new \Exception('CLIENT_NOT_FOUND');
                }

                if ($currentClient->credits <= 0) {
                    throw new \Exception('NO_CREDITS');
                }

                DB::connection('mysql_main')
                    ->table('clients')
                    ->where('id', $client->id)
                    ->decrement('credits', 1);
            });

            // 🧾 INSERT INVOICE
            $id = DB::connection($db)
                ->table('invoices')
                ->insertGetId([
                    'company_id' => $request->company_id,
                    'amount' => $request->amount,
                    'status' => $request->status ?? 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'message' => 'Invoice created',
                'id' => $id,
                'client_id' => $client->id,
                'db_used' => $db
            ], 201);

        } catch (\Exception $e) {

            // 🔥 AICI VEZI EXACT EROAREA
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function show(Request $request, $id)
    {
        $db = $request->attributes->get('db_connection');

        $invoice = DB::connection($db)
            ->table('invoices')
            ->where('id', $id)
            ->first();

        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found'], 404);
        }

        return response()->json($invoice);
    }

    public function update(Request $request, $id)
    {
        $db = $request->attributes->get('db_connection');

        $invoice = DB::connection($db)
            ->table('invoices')
            ->where('id', $id)
            ->first();

        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found'], 404);
        }

        DB::connection($db)
            ->table('invoices')
            ->where('id', $id)
            ->update([
                'amount' => $request->amount ?? $invoice->amount,
                'status' => $request->status ?? $invoice->status,
                'updated_at' => now(),
            ]);

        return response()->json(['message' => 'Invoice updated']);
    }

    public function destroy(Request $request, $id)
    {
        $db = $request->attributes->get('db_connection');

        $invoice = DB::connection($db)
            ->table('invoices')
            ->where('id', $id)
            ->first();

        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found'], 404);
        }

        DB::connection($db)
            ->table('invoices')
            ->where('id', $id)
            ->delete();

        return response()->json(['message' => 'Invoice deleted']);
    }
}