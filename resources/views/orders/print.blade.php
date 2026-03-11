<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zamówienie {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        .order-info {
            margin-bottom: 30px;
        }
        .order-info table {
            width: 100%;
        }
        .order-info td {
            padding: 5px;
        }
        .client-info {
            margin-bottom: 30px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .client-info h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #333;
            color: white;
        }
        .qr-cell {
            text-align: center;
            width: 120px;
        }
        .qr-cell img {
            max-width: 100px;
            max-height: 100px;
        }
        .total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            padding: 10px;
            background: #e9ecef;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .qr-note {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Zamówienie nr {{ $order->order_number }}</h1>
        <p>Data utworzenia: {{ $order->created_at->format('d-m-Y H:i') }}</p>
        <p>Data zamówienia: {{ $order->order_date->format('d-m-Y') }}</p>
        <p>Status: 
            @switch($order->status)
                @case('new') Nowe @break
                @case('processing') W realizacji @break
                @case('completed') Zakończone @break
                @case('cancelled') Anulowane @break
                @default {{ $order->status }}
            @endswitch
        </p>
    </div>

    <div class="client-info">
        <h3>Dane klienta:</h3>
        <table style="border: none; background: transparent;">
            <tr>
                <td style="border: none; width: 120px;"><strong>Nazwa:</strong></td>
                <td style="border: none;">{{ $order->client->name }}</td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Email:</strong></td>
                <td style="border: none;">{{ $order->client->email }}</td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Telefon:</strong></td>
                <td style="border: none;">{{ $order->client->phone ?? 'Brak' }}</td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Firma:</strong></td>
                <td style="border: none;">{{ $order->client->company ?? 'Brak' }}</td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Adres:</strong></td>
                <td style="border: none;">{{ $order->client->address ?? 'Brak' }}</td>
            </tr>
            <tr>
                <td style="border: none;"><strong>NIP:</strong></td>
                <td style="border: none;">{{ $order->client->nip ?? 'Brak' }}</td>
            </tr>
        </table>
    </div>

    <h3>Produkty w zamówieniu:</h3>
    <table>
        <thead>
            <tr>
                <th>Lp.</th>
                <th>Produkt</th>
                <th>SKU</th>
                <th>Cena</th>
                <th>Ilość</th>
                <th>Wartość</th>
                <th>Kod QR</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ number_format($product->pivot->price, 2) }} zł</td>
                <td>{{ $product->pivot->quantity }}</td>
                <td>{{ number_format($product->pivot->price * $product->pivot->quantity, 2) }} zł</td>
                <td class="qr-cell">
                    <img src="data:image/svg+xml;base64,{{ $qrCodes[$product->id] }}" alt="QR">
                    <div class="qr-note">
                        ID zam: {{ $order->id }}<br>
                        ID prod: {{ $product->id }}
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        RAZEM DO ZAPŁATY: {{ number_format($order->total_amount, 2) }} zł
    </div>

    @if($order->notes)
    <div style="margin-top: 20px; padding: 10px; border: 1px dashed #ccc;">
        <strong>Uwagi do zamówienia:</strong>
        <p>{{ $order->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Dokument wygenerowano: {{ now()->format('d-m-Y H:i:s') }}</p>
        <p>System Zarządzania Zamówieniami</p>
    </div>
</body>
</html>
