<?php
// app/Http/Controllers/ClientController.php
namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::withCount('orders')
            ->latest()
            ->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'nip' => 'nullable|string|max:20|unique:clients,nip',
        ]);

        Client::create($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Klient został dodany pomyślnie.');
    }

    public function show(Client $client): View
    {
        $client->load(['orders' => function($query) {
            $query->latest()->limit(5);
        }]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'nip' => 'nullable|string|max:20|unique:clients,nip,' . $client->id,
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Dane klienta zostały zaktualizowane.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        // Sprawdź czy klient ma zamówienia
        if ($client->orders()->exists()) {
            return back()->with('error', 'Nie można usunąć klienta, który ma zamówienia.');
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Klient został usunięty.');
    }
}
