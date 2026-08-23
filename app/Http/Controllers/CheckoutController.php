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
    private const TAX_RATE = 0.13;
    private const SHIPPING_COST = 2000;

    /**
     * Muestra el formulario de Checkout.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Tu carrito está vacío. Agrega productos antes de proceder al pago.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * self::TAX_RATE;
        $shipping = $subtotal > 0 ? self::SHIPPING_COST : 0;
        $total = $subtotal + $tax + $shipping;

        $user = auth()->user();

        return view('checkout.index', compact(
            'cart',
            'subtotal',
            'tax',
            'shipping',
            'total',
            'user'
        ));
    }

    /**
     * Procesa la compra y efectúa el pago con PayPal utilizando el SDK oficial.
     */
    public function store(Request $request, \App\Services\PayPalService $payPalService)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:50',
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|in:paypal,tarjeta,sinpe',
            'paypal_email' => 'required_if:payment_method,paypal|nullable|email',
        ], [
            'shipping_name.required' => 'El nombre completo es obligatorio.',
            'shipping_phone.required' => 'El número de teléfono es obligatorio.',
            'shipping_address.required' => 'La dirección de envío es obligatoria.',
            'payment_method.required' => 'Selecciona un método de pago.',
            'paypal_email.required_if' => 'Ingresa tu correo asociado a tu cuenta de PayPal.',
            'paypal_email.email' => 'El correo de PayPal no tiene un formato válido.',
        ]);

        try {
            $order = DB::transaction(function () use ($request, $cart, $payPalService) {
                $subtotal = 0;

                // 1. Verificar stock disponible para cada producto
                foreach ($cart as $productId => $item) {
                    $product = Product::find($productId);
                    if (!$product || $product->stock < $item['quantity']) {
                        throw new \Exception("El producto '{$item['name']}' no cuenta con suficiente stock.");
                    }
                    $subtotal += $item['price'] * $item['quantity'];
                }

                $tax = $subtotal * self::TAX_RATE;
                $shipping = $subtotal > 0 ? self::SHIPPING_COST : 0;
                $total = $subtotal + $tax + $shipping;

                // Procesar pago con el SDK de PayPal
                $paypalOrderId = $request->paypal_order_id;
                if (!$paypalOrderId && $request->payment_method === 'paypal') {
                    $paypalResult = $payPalService->processPayment($cart, $subtotal, $tax, $shipping, $total);
                    $paypalOrderId = $paypalResult['id'];
                }

                // Generar número de seguimiento único
                $trackingNumber = 'TRK-' . date('Ymd') . '-' . strtoupper(Str::random(6));

                // 2. Crear la orden en la base de datos
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'shipping_cost' => $shipping,
                    'total' => $total,
                    'payment_method' => $request->payment_method,
                    'paypal_order_id' => $paypalOrderId,
                    'shipping_name' => $request->shipping_name,
                    'shipping_phone' => $request->shipping_phone,
                    'shipping_address' => $request->shipping_address,
                    'tracking_number' => $trackingNumber,
                    'status' => 'Pagado',
                ]);

                // 3. Crear los ítems del pedido y descontar el inventario
                foreach ($cart as $productId => $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $productId,
                        'product_name' => $item['name'],
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['price'] * $item['quantity'],
                    ]);

                    Product::where('id', $productId)->decrement('stock', $item['quantity']);
                }

                // 4. Limpiar la sesión del carrito
                session()->forget('cart');

                return $order;
            });

            return redirect()
                ->route('checkout.show', $order)
                ->with('success', '¡Pago procesado exitosamente con PayPal! Tu pedido ha sido confirmado.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Muestra la confirmación del pedido y la factura digital.
     */
    public function show(Order $order)
    {
        // Verificar que el pedido pertenezca al usuario logueado
        if ($order->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para ver este pedido.');
        }

        $order->load(['items.product', 'user']);

        return view('checkout.show', compact('order'));
    }
}
