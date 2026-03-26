<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Baze</title>
    <style>
        body { font-family: Arial; padding:40px; }
        .ok { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h1>Status baze de date</h1>

@foreach($db_status as $db => $info)

    <h2>
        {{ $db }}:
        @if($info['status'])
            <span class="ok">✅ OK</span>
        @else
            <span class="error">❌ EROARE</span>
        @endif
    </h2>

    @if($info['status'])

        {{-- MAIN CLIENTI --}}
        @if(isset($info['data']))
            <h3>Clients:</h3>
            <ul>
                @foreach($info['data'] as $c)
                    <li>{{ $c->id }} - {{ $c->name }} ({{ $c->type }})</li>
                @endforeach
            </ul>
        @endif

        {{-- COMPANIES --}}
        @if(isset($info['companies']))
            <h3>Companies:</h3>
            <ul>
                @foreach($info['companies'] as $c)
                    <li>{{ $c->id }} - {{ $c->name }}</li>
                @endforeach
            </ul>
        @endif

        {{-- INVOICES --}}
        @if(isset($info['invoices']))
            <h3>Invoices:</h3>
            <ul>
                @foreach($info['invoices'] as $i)
                    <li>ID: {{ $i->id }} | Amount: {{ $i->amount }} | Status: {{ $i->status }}</li>
                @endforeach
            </ul>
        @endif

    @endif

@endforeach

</body>
</html>