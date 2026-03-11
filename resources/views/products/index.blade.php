@extends('layouts.app')

@section('title', 'Produkty')
@section('page-title', 'Lista produktów')
@section('page-actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary">Nowy produkt</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nazwa</th>
                    <th>SKU</th>
                    <th>Cena</th>
                    <th>Stan</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ number_format($product->price, 2) }} zł</td>
                    <td>{{ $product->stock }} szt.</td>
                    <td>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">Pokaż</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edytuj</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno?')">Usuń</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Brak produktów</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        {{ $products->links() }}
    </div>
</div>
@endsection
