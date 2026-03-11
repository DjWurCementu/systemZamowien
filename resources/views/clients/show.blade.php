@extends('layouts.app')

@section('title', 'Szczegóły klienta')
@section('page-title', 'Profil klienta: ' . $client->name)
@section('page-actions')
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
            Edytuj
        </a>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
            Powrót
        </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-circle me-2"></i>Dane podstawowe
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="100">ID:</th>
                        <td>#{{ $client->id }}</td>
                    </tr>
                    <tr>
                        <th>Nazwa:</th>
                        <td>{{ $client->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>
                            <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Telefon:</th>
                        <td>
                            @if($client->phone)
                                <a href="tel:{{ $client->phone }}">{{ $client->phone }}</a>
                            @else
                                <span class="text-muted">Brak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Firma:</th>
                        <td>{{ $client->company ?? 'Brak' }}</td>
                    </tr>
                    <tr>
                        <th>NIP:</th>
                        <td>{{ $client->nip ?? 'Brak' }}</td>
                    </tr>
                    <tr>
                        <th>Adres:</th>
                        <td>{{ $client->address ?? 'Brak' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shopping-bag me-2"></i>Zamówienia klienta
                </h5>
                <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus-circle me-1"></i>Nowe zamówienie
                </a>
            </div>
            <div class="card-body">
                @if($client->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nr zamówienia</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                    <th>Wartość</th>
                                    <th>Liczba produktów</th>
                                    <th>Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->order_date->format('d-m-Y') }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('new')
                                                <span class="badge bg-info">Nowe</span>
                                                @break
                                            @case('processing')
                                                <span class="badge bg-warning">W realizacji</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Zakończone</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Anulowane</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ number_format($order->total_amount, 2) }} zł</td>
                                    <td>{{ $order->products->count() }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                                            Pokaż
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-3">Klient nie ma jeszcze żadnych zamówień</p>
                        <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Utwórz pierwsze zamówienie
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
