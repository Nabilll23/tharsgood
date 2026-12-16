<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity < 1 || $quantity > $product->stock) {
            return back()->with('error', 'Jumlah produk tidak valid.');
        }

        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;

        if ($currentQuantity + $quantity > $product->stock) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $currentQuantity + $quantity,
            'image' => $product->image,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}