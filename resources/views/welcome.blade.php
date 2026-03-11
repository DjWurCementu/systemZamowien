@extends('layouts.app')

@section('title', 'Strona główna')
@section('page-title', 'Panel główny')

@section('content')
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Klienci</h5>
                <p class="card-text">Zarządzaj listą klientów</p>
                <a href="{{ route('clients.index') }}" class="btn btn-primary">Przejdź do klientów</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Produkty</h5>
                <p class="card-text">Zarządzaj produktami</p>
                <a href="{{ route('products.index') }}" class="btn btn-success">Przejdź do produktów</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Zamówienia</h5>
                <p class="card-text">Zarządzaj zamówieniami</p>
                <a href="{{ route('orders.index') }}" class="btn btn-info">Przejdź do zamówień</a>
            </div>
        </div>
    </div>
</div>
@endsection
