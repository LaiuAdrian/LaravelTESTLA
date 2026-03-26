<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Client;

class ClientAuthenticate
{
    public function handle($request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');

        if (!$apiKey) {
            return response()->json(['error' => 'API key missing'], 401);
        }

        $client = Client::where('api_key', $apiKey)->first();

        if (!$client) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        $db = match($client->id) {
            1 => 'mysql_shared',
            2 => 'mysql_client_1',
            3 => 'mysql_client_2',
            default => null
        };

        $request->attributes->set('client', $client);
        $request->attributes->set('db_connection', $db);

        return $next($request);
    }
}