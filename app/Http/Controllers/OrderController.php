<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('client')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'order_date' => 'required|date',
            'status' => 'required|in:new,processing,completed,cancelled',
            'notes' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        \DB::beginTransaction();

        try {
            $order = Order::create([
                'client_id' => $validated['client_id'],
                'order_date' => $validated['order_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'total_amount' => 0,
            ]);

            $total = 0;
            $productsData = [];

            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Niewystarczająca ilość produktu: {$product->name}");
                }

                $productsData[$product->id] = [
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ];

                $total += $product->price * $item['quantity'];
                $product->decrement('stock', $item['quantity']);
            }

            $order->products()->attach($productsData);
            $order->update(['total_amount' => $total]);

            \DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Zamówienie utworzone pomyślnie.');

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load(['client', 'products']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $order->load('products');
        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'order_date' => 'required|date',
            'status' => 'required|in:new,processing,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return redirect()->route('orders.index')
            ->with('success', 'Zamówienie zaktualizowane.');
    }

    public function destroy(Order $order)
    {
        \DB::beginTransaction();
        try {
            foreach ($order->products as $product) {
                $product->increment('stock', $product->pivot->quantity);
            }
            $order->delete();
            \DB::commit();
            return redirect()->route('orders.index')
                ->with('success', 'Zamówienie usunięte.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Błąd podczas usuwania.');
        }
    }

    /**
     * NOWA METODA: Drukuj zamówienie jako PDF z kodami QR
     */
    public function print(Order $order)
    {
        $order->load(['client', 'products']);
        
        // Generuj QR kody dla każdego produktu
        $qrCodes = [];
        foreach ($order->products as $product) {
            $qrData = $order->id . '|' . $product->id;
            $qrCodes[$product->id] = base64_encode(
                QrCode::format('svg')->size(100)->generate($qrData)
            );
        }
        
        $pdf = Pdf::loadView('orders.print', [
            'order' => $order,
            'qrCodes' => $qrCodes
        ]);
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream("zamowienie-{$order->order_number}.pdf");
    }
}
