<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{

    // Cart-ஐ session-ல store பண்றோம்
    private function getCart()
    {
        return session()->get('cart', []);
    }

    public function index()
    {
        $cart = $this->getCart();
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('cart', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = $this->getCart();

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'emoji' => $product->emoji,
                'price' => $product->price,
                'qty' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', "{$product->emoji} {$product->name} cart-ல add ஆச்சு!");
    }

    public function updateMultiple(Request $request)
    {
        $cart = $this->getCart();
        $quantities = $request->input('qty', []);

        // Fetch all products that have a requested quantity > 0
        $productIds = array_keys(array_filter($quantities, function ($q) {
            return $q > 0; }));
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($quantities as $id => $qty) {
            if ($qty > 0 && isset($products[$id])) {
                $product = $products[$id];
                $cart[$id] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'emoji' => $product->emoji,
                    'price' => $product->price,
                    'qty' => $qty,
                ];
            } elseif ($qty == 0 && isset($cart[$id])) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully! Checkout below.');
    }

    public function remove($id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back()->with('success', 'Product removed.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'customer_address' => 'nullable|string'
        ]);

        $cart = $this->getCart();
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

        if (empty($cart)) {
            return back()->with('error', 'Cart காலியா இருக்கு!');
        }

        // Create Order
        $order = \App\Models\Order::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        // Create Order Items
        foreach ($cart as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['qty'],
            ]);
        }

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('payment.page', $order->id)->with('success', 'Order created successfully! Please complete payment.');
    }

    public function payment(\App\Models\Order $order)
    {
        // Ensure the order is still pending
        if ($order->status !== 'pending') {
            return redirect('/')->with('error', 'This order is already processed.');
        }

        return view('payment', compact('order'));
    }

    public function confirmPayment(Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'utr_number' => 'nullable|string|max:255',
        ]);

        $order->update([
            'utr_number' => $request->utr_number,
            'status' => 'completed',
        ]);

        // Send Email to Admin
        try {
            \Illuminate\Support\Facades\Mail::to('admin@ayngarancrackers.com') // Ensure this is replaced with the correct admin email logic or .env
                ->send(new \App\Mail\AdminOrderNotification($order));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Could not send admin order email: ' . $e->getMessage());
        }

        return redirect('/')->with('success', 'Payment confirmed! Your order has been placed and the admin has been notified.');
    }
}