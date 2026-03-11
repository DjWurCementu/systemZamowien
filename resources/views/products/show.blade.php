@extends('layouts.app')

@section('title', 'Szczegóły produktu')
@section('page-title', 'Produkt: ' . $product->name)
@section('page-actions')
    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edytuj</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Powrót</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table">
            <tr>
                <th style="width: 200px;">ID:</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>Nazwa:</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th>SKU:</th>
                <td>{{ $product->sku }}</td>
            </tr>
            <tr>
                <th>Cena:</th>
                <td>{{ number_format($product->price, 2) }} zł</td>
            </tr>
            <tr>
                <th>Stan magazynowy:</th>
                <td>{{ $product->stock }} szt.</td>
            </tr>
            <tr>
                <th>Kategoria:</th>
                <td>{{ $product->category ?? 'Brak' }}</td>
            </tr>
            <tr>
                <th>Opis:</th>
                <td>{{ $product->description ?? 'Brak opisu' }}</td>
            </tr>
            <tr>
                <th>Data dodania:</th>
                <td>{{ $product->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <th>Ostatnia aktualizacja:</th>
                <td>{{ $product->updated_at->format('d-m-Y H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
