@extends('layouts.app')

@section('title', 'Zamówienia')
@section('page-title', 'Lista zamówień')
@section('page-actions')
    <a href="{{ route('orders.create') }}" class="btn btn-primary">Nowe zamówienie</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nr zamówienia</th>
                    <th>Klient</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Wartość</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->client->name }}</td>
                    <td>{{ $order->order_date->format('d-m-Y') }}</td>
                    <td>
                        @switch($order->status)
                            @case('new') Nowe @break
                            @case('processing') W realizacji @break
                            @case('completed') Zakończone @break
                            @case('cancelled') Anulowane @break
                            @default {{ $order->status }}
                        @endswitch
                    </td>
                    <td>{{ number_format($order->total_amount, 2) }} zł</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">Pokaż</a>
                        <a href="{{ route('orders.print', $order) }}" class="btn btn-sm btn-success">PDF</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno?')">Usuń</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Brak zamówień</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $orders->links() }}
    </div>
</div>
@endsection
