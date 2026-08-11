<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_product_to_cart(): void
    {
        $product = Product::create($this->productData());

        $this->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart.' . $product->id, 2);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Test Sofa');
    }

    public function test_customer_can_update_and_remove_cart_item(): void
    {
        $product = Product::create($this->productData());

        $this->withSession(['cart' => [$product->id => 2]])
            ->patch(route('cart.update', $product), ['quantity' => 4])
            ->assertSessionHas('cart.' . $product->id, 4);

        $this->withSession(['cart' => [$product->id => 4]])
            ->delete(route('cart.remove', $product))
            ->assertSessionMissing('cart.' . $product->id);
    }

    public function test_customer_can_place_order_from_cart(): void
    {
        $product = Product::create($this->productData(['price' => 1200]));

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Cart Customer',
                'customer_email' => 'cart@example.com',
                'customer_phone' => '+855 12 345 678',
                'shipping_address' => 'Phnom Penh',
                'notes' => 'Call before delivery.',
            ])
            ->assertRedirect();

        $order = Order::with('items')->firstOrFail();

        $this->assertSame('Cart Customer', $order->customer_name);
        $this->assertEquals(2400, (float) $order->subtotal);
        $this->assertSame(1, $order->items->count());
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame(8, $product->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'product_slug' => 'test-sofa',
            'line_total' => 2400,
        ]);
    }

    public function test_sold_out_product_cannot_be_added_to_cart(): void
    {
        $product = Product::create($this->productData(['stock' => 0]));

        $this->post(route('cart.add', $product), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionMissing('cart.' . $product->id);
    }

    private function productData(array $overrides = []): array
    {
        return [
            'name' => 'Test Sofa',
            'slug' => 'test-sofa',
            'category' => 'Indoor',
            'designer' => 'Test Studio',
            'certification' => 'FSC Certified',
            'description' => 'A sofa for cart testing.',
            'price' => 1999,
            'stock' => 10,
            'image' => 'sofa1.png',
            'material' => 'Fabric',
            'dimensions' => '200 x 100 x 70 cm',
            ...$overrides,
        ];
    }
}
