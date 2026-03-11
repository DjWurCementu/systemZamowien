@extends('layouts.app')

@section('title', 'Nowe zamówienie')
@section('page-title', 'Utwórz nowe zamówienie')
@section('page-actions')
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Powrót</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
            @csrf
            
            <div class="mb-3">
                <label for="client_id" class="form-label">Klient</label>
                <select class="form-control @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                    <option value="">-- Wybierz klienta --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }} ({{ $client->email }})
                        </option>
                    @endforeach
                </select>
                @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="order_date" class="form-label">Data zamówienia</label>
                <input type="date" class="form-control @error('order_date') is-invalid @enderror" id="order_date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" required>
                @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>Nowe</option>
                    <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>W realizacji</option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Zakończone</option>
                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Anulowane</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Produkty</label>
                <div id="products">
                    <div class="row mb-2 product-row">
                        <div class="col-md-6">
                            <select name="products[0][id]" class="form-control product-select" required>
                                <option value="">-- Wybierz produkt --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                        {{ $product->name }} - {{ number_format($product->price, 2) }} zł (dostępne: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="products[0][quantity]" class="form-control quantity" placeholder="Ilość" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <span class="form-control-plaintext price-display">0.00 zł</span>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-product" style="display: none;">Usuń</button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-success mt-2" id="addProduct">+ Dodaj produkt</button>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Uwagi</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <h5>Razem: <span id="totalAmount">0.00</span> zł</h5>
            </div>

            <button type="submit" class="btn btn-primary">Utwórz zamówienie</button>
        </form>
    </div>
</div>

<script>
let productIndex = 1;

document.getElementById('addProduct').addEventListener('click', function() {
    const template = document.querySelector('.product-row').cloneNode(true);
    
    template.querySelectorAll('select, input').forEach(field => {
        field.name = field.name.replace('[0]', `[${productIndex}]`);
        field.value = '';
    });
    
    template.querySelector('.remove-product').style.display = 'inline-block';
    template.querySelector('.price-display').textContent = '0.00 zł';
    
    document.getElementById('products').appendChild(template);
    productIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-product')) {
        e.target.closest('.product-row').remove();
        calculateTotal();
    }
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select') || e.target.classList.contains('quantity')) {
        updateRowPrice(e.target.closest('.product-row'));
        calculateTotal();
    }
});

function updateRowPrice(row) {
    const select = row.querySelector('.product-select');
    const quantity = row.querySelector('.quantity').value || 0;
    const price = select.selectedOptions[0]?.dataset.price || 0;
    
    const total = price * quantity;
    row.querySelector('.price-display').textContent = total.toFixed(2) + ' zł';
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.price-display').forEach(display => {
        total += parseFloat(display.textContent) || 0;
    });
    document.getElementById('totalAmount').textContent = total.toFixed(2);
}
</script>
@endsection
