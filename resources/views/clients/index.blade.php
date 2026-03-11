@extends('layouts.app')

@section('title', 'Klienci')
@section('page-title', 'Lista klientów')
@section('page-actions')
    <a href="{{ route('clients.create') }}" class="btn btn-primary">Nowy klient</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nazwa</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Firma</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone ?? '-' }}</td>
                    <td>{{ $client->company ?? '-' }}</td>
                    <td>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-info">Pokaż</a>
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">Edytuj</a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno?')">Usuń</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Brak klientów</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $clients->links() }}
    </div>
</div>
@endsection
