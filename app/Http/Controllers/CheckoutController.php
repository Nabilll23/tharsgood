<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function shippingRates()
    {
        return [
            'JNE' => 18000,
            'JNT' => 16000,
            'SiCepat' => 17000,
            'POS' => 15000,
        ];
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $shippingRates = $this->shippingRates();

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('checkout.index', compact('cart', 'shippingRates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'shipping_courier' => 'required|in:JNE,JNT,SiCepat,POS',
            'payment_method' => 'required|in:transfer,va,qris,cod',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $rates = $this->shippingRates();
        $shippingCost = $rates[$request->shipping_courier];

        try {
            $order = DB::transaction(function () use (
                $cart,
                $request,
                $shippingCost
            ) {
                $total = 0;
                $items = [];

                foreach ($cart as $id => $item) {
                    $product = Product::where('is_active', true)
                        ->lockForUpdate()
                        ->findOrFail($id);

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1 || $product->stock < $quantity) {
                        throw new \RuntimeException(
                            'Stok produk ' . $product->name . ' tidak mencukupi.'
                        );
                    }

                    $subtotal = $product->price * $quantity;
                    $total += $subtotal;

                    $items[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => 'THAR-' . strtoupper(Str::random(10)),
                    'customer_name' => $request->customer_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal_code' => $request->postal_code,
                    'shipping_courier' => $request->shipping_courier,
                    'shipping_cost' => $shippingCost,
                    'total_price' => $total + $shippingCost,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                ]);

                foreach ($items as $item) {
                    $product = $item['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });

            session()->forget('cart');

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat.');

        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
