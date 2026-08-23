<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_requires_authentication(): void
    {
        $response = $this->get('/checkout');
        $response->assertRedirect('/login');
    }

    public function test_checkout_redirects_to_cart_if_cart_is_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/checkout');
        $response->assertRedirect('/carrito');
    }

    public function test_user_can_process_checkout_with_paypal_successfully(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Electrónica', 'slug' => 'electronica']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Laptop Pro',
            'description' => 'Laptop de alta gama',
            'price' => 500000,
            'stock' => 10,
        ]);

        $cart = [
            $product->id => [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 2,
                'stock' => $product->stock,
                'image' => null,
            ]
        ];

        $response = $this->actingAs($user)
            ->withSession(['cart' => $cart])
            ->post('/checkout', [
                'shipping_name' => 'Samuel Gómez',
                'shipping_phone' => '8888-8888',
                'shipping_address' => 'San José, Costa Rica',
                'payment_method' => 'paypal',
                'paypal_email' => 'samuel@paypal.com',
            ]);

        $order = Order::first();

        $this->assertNotNull($order);
        $response->assertRedirect('/checkout/confirmacion/' . $order->id);
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals('paypal', $order->payment_method);
        $this->assertEquals('Pagado', $order->status);
        $this->assertStringStartsWith('TRK-', $order->tracking_number);

        // Verificar que el stock se descontó de 10 a 8
        $this->assertEquals(8, $product->fresh()->stock);

        // Verificar que se crearon los ítems
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        // Verificar que el carrito quedó vacío
        $this->assertNull(session('cart'));
    }

    public function test_user_can_view_order_confirmation(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'subtotal' => 100000,
            'tax' => 13000,
            'shipping_cost' => 2000,
            'total' => 115000,
            'payment_method' => 'paypal',
            'shipping_name' => 'Samuel Gómez',
            'shipping_phone' => '88888888',
            'shipping_address' => 'San José',
            'tracking_number' => 'TRK-20260822-ABC123',
            'status' => 'Pagado',
        ]);

        $response = $this->actingAs($user)->get('/checkout/confirmacion/' . $order->id);
        $response->assertStatus(200);
        $response->assertSee('TRK-20260822-ABC123');
        $response->assertSee('Factura Electrónica');
    }
}
