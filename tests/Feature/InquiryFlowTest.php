<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_contact_inquiry(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Sofa Buyer',
            'email' => 'buyer@example.com',
            'phone' => '+855 12 345 678',
            'interested_sofa' => 'Nero Sectional Sofa',
            'message' => 'Please send a quotation.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'buyer@example.com',
            'interested_sofa' => 'Nero Sectional Sofa',
            'status' => 'new',
        ]);
    }

    public function test_authenticated_customer_inquiry_is_linked_to_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('contact.store'), [
            'name' => $user->name,
            'email' => $user->email,
            'message' => 'I need sizing advice.',
        ]);

        $this->assertDatabaseHas('inquiries', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
    }
}
