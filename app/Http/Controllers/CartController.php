<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private const TAX_RATE = 0.13;
    private const SHIPPING_COST = 2000;

    /**
     * Muestra el carrito.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * self::TAX_RATE;

        $shipping = $subtotal > 0
            ? self::SHIPPING_COST
            : 0;

        $total = $subtotal + $tax + $shipping;

        return view('cart.index', compact(
            'cart',
            'subtotal',
            'tax',
            'shipping',
            'total'
        ));
    }

    /**
     * Agrega un producto al carrito.
     */
    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            // No permitir superar el stock disponible
            if ($cart[$product->id]['quantity'] < $product->stock) {
                $cart[$product->id]['quantity']++;
            }

        } else {

            if ($product->stock <= 0) {
                return back()->with(
                    'error',
                    'Este producto no tiene stock disponible.'
                );
            }

            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'stock' => $product->stock,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    /**
     * Actualiza la cantidad de un producto.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $product->stock,
            ],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $request->quantity;

            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cantidad actualizada.');
    }

    /**
     * Elimina un producto del carrito.
     */
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);

            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vaciar completamente el carrito.
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()
            ->route('cart.index')
            ->with('success', 'Carrito vaciado.');
    }
}