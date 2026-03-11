@extends('layouts.app')

@section('title', 'Szczegóły zamówienia')
@section('page-title', 'Zamówienie: ' . $order->order_number)
@section('page-actions')
    <a href="{{ route('orders.print', $order) }}" class="btn btn-info" target="_blank">Drukuj PDF</a>
    <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Edytuj</a>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Powrót</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Dane zamówienia</div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Numer zamówienia:</th>
                        <td>{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <th>Data zamówienia:</th>
                        <td>{{ $order->order_date->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @switch($order->status)
                                @case('new') Nowe @break
                                @case('processing') W realizacji @break
                                @case('completed') Zakończone @break
                                @case('cancelled') Anulowane @break
                                @default {{ $order->status }}
                            @endswitch
                        </td>
                    </tr>
                    <tr>
                        <th>Wartość całkowita:</th>
                        <td><strong>{{ number_format($order->total_amount, 2) }} zł</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Dane klienta</div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Nazwa:</th>
                        <td>{{ $order->client->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $order->client->email }}</td>
                    </tr>
                    <tr>
                        <th>Telefon:</th>
                        <td>{{ $order->client->phone ?? 'Brak' }}</td>
                    </tr>
                    <tr>
                        <th>Adres:</th>
                        <td>{{ $order->client->address ?? 'Brak' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Produkty w zamówieniu</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Produkt</th>
                    <th>SKU</th>
                    <th>Cena jednostkowa</th>
                    <th>Ilość</th>
                    <th>Wartość</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ number_format($product->pivot->price, 2) }} zł</td>
                    <td>{{ $product->pivot->quantity }}</td>
                    <td>{{ number_format($product->pivot->price * $product->pivot->quantity, 2) }} zł</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Razem:</th>
                    <th>{{ number_format($order->total_amount, 2) }} zł</th>
                </tr>
            </tfoot>
        </table>

        @if($order->notes)
        <div class="mt-3">
            <strong>Uwagi:</strong>
            <p>{{ $order->notes }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
