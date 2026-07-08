<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    // ── Customer: Order history ────────────────────────────────────────
    public function index()
    {
        $orders = auth()->user()
                        ->orders()
                        ->with('orderItems')
                        ->latest()
                        ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // ── Customer: Checkout review page ────────────────────────────────
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                             ->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        return view('orders.checkout', compact('cart', 'total'));
    }

    // ── Customer: Place order ─────────────────────────────────────────
    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                             ->with('error', 'Your cart is empty.');
        }

        // Validate shipping fields
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:50',
            'shipping_address_line1' => 'required|string|max:255',
            'shipping_address_line2' => 'nullable|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_postcode' => 'required|string|max:20',
            'shipping_state' => 'required|string|max:100',
            'shipping_country' => 'required|string|max:100',
        ]);

        // Validate stock before creating order
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')
                                 ->with('error', "Insufficient stock for {$item['name']}.");
            }
        }

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        // Create order (include shipping info)
        $order = Order::create([
            'user_id'      => auth()->id(),
            'total_amount' => $total,
            'status'       => 'pending',
            'shipping_name' => $request->shipping_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address_line1' => $request->shipping_address_line1,
            'shipping_address_line2' => $request->shipping_address_line2,
            'shipping_city' => $request->shipping_city,
            'shipping_postcode' => $request->shipping_postcode,
            'shipping_state' => $request->shipping_state,
            'shipping_country' => $request->shipping_country,
        ]);

        // Create order items and decrement stock
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'subtotal'   => $item['price'] * $item['quantity'],
            ]);

            Product::where('id', $productId)
                   ->decrement('stock', $item['quantity']);
        }

        // Clear the cart session
        session()->forget('cart');

        return redirect()->route('orders.show', $order)
                         ->with('success', 'Order placed successfully! 🎉');
    }

    // ── Customer: View single order (gate-protected) ───────────────────
    public function show(Order $order)
    {
        // Prevent customers from viewing other users' orders
        $this->authorize('view', $order);

        $order->load('orderItems.product', 'user');

        return view('orders.show', compact('order'));
    }

    // ── Admin: All orders with search/filter ──────────────────────────
    public function adminIndex(Request $request)
    {
        $query = Order::with(['user', 'orderItems'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by customer name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // ── Admin: Update order status ────────────────────────────────────
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', "Order #{$order->id} status updated to {$request->status}.");
    }
}
