<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_switch_storefront_to_khmer(): void
    {
        $this->post(route('language.update', 'km'))
            ->assertRedirect();

        $this->withSession(['locale' => 'km'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('ទំព័រដើម')
            ->assertSee('សាឡុង');
    }

    public function test_admin_navigation_uses_selected_language(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->withSession(['locale' => 'km'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('ផ្ទាំងគ្រប់គ្រង')
            ->assertSee('ការបញ្ជាទិញ');
    }
}
