<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_is_forbidden_from_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Test Admin Sofa',
            'slug' => 'test-admin-sofa',
            'category' => 'Indoor',
            'designer' => 'Admin Studio',
            'certification' => 'FSC Certified',
            'description' => 'A sofa created from the admin panel.',
            'price' => 1999,
            'stock' => 6,
            'image' => 'sofa1.png',
            'material' => 'Fabric and oak',
            'dimensions' => '240 x 100 x 75 cm',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'test-admin-sofa',
            'designer' => 'Admin Studio',
            'stock' => 6,
        ]);
    }

    public function test_admin_can_create_product_with_uploaded_photo(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Uploaded Photo Sofa',
            'category' => 'Indoor',
            'designer' => 'Upload Studio',
            'certification' => 'FSC Certified',
            'description' => 'A sofa with an uploaded product photo.',
            'price' => 2499,
            'stock' => 3,
            'image_upload' => UploadedFile::fake()->image('sofa-upload.jpg', 900, 560),
            'material' => 'Fabric and ash',
            'dimensions' => '250 x 100 x 76 cm',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'uploaded-photo-sofa')->firstOrFail();

        $this->assertStringStartsWith('uploaded-photo-sofa-', $product->image);
        $this->assertFileExists(public_path('images/' . $product->image));

        File::delete(public_path('images/' . $product->image));
    }

    public function test_admin_can_update_inquiry_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $inquiry = Inquiry::create([
            'name' => 'Buyer',
            'email' => 'buyer@example.com',
            'message' => 'Please contact me.',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.inquiries.update', $inquiry), ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
        ]);
    }

    public function test_admin_can_view_and_update_orders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = Order::create([
            'customer_name' => 'Order Customer',
            'customer_email' => 'order@example.com',
            'customer_phone' => '+855 12 345 678',
            'shipping_address' => 'Phnom Penh',
            'subtotal' => 2400,
            'status' => 'pending',
        ]);

        $order->items()->create([
            'product_name' => 'Test Sofa',
            'product_slug' => 'test-sofa',
            'unit_price' => 1200,
            'quantity' => 2,
            'line_total' => 2400,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Order Customer');

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Test Sofa');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }
}
