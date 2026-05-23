<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $orders  = $query->paginate(10)->withQueryString();
        $users   = User::orderBy('username')->get();
        $statuses = ['pending', 'paid', 'shipped', 'done'];

        return view('orders.index', compact('orders', 'users', 'statuses'));
    }

    public function create()
    {
        $users    = User::orderBy('username')->get();
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'status'               => 'required|in:pending,paid,shipped,done',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $itemsData  = [];

        foreach ($validated['items'] as $item) {
            $product     = Product::findOrFail($item['product_id']);
            $price       = $product->price;
            $totalPrice += $price * $item['quantity'];

            $itemsData[] = [
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $price,
            ];
        }

        $order = Order::create([
            'user_id'     => $validated['user_id'],
            'total_price' => $totalPrice,
            'status'      => $validated['status'],
        ]);

        foreach ($itemsData as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product.category']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $statuses = ['pending', 'paid', 'shipped', 'done'];
        $order->load(['user', 'orderItems.product']);

        return view('orders.edit', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,shipped,done',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dihapus.');
    }
}
