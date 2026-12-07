<?php

namespace Tests\Feature;

use App\Models\Rsvp;
use App\Models\User;
use App\Models\Wedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProductCloseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_guest_can_rsvp_to_a_published_wedding(): void
    {
        $wedding = Wedding::factory()->published()->create();

        $this->postJson('/api/wedding/'.$wedding->slug.'/rsvp', [
            'name' => 'Ada Guest',
            'email' => 'ada@example.com',
            'attendance' => 'yes',
            'guests' => 2,
            'message' => 'Cannot wait',
        ])->assertCreated();

        $this->assertDatabaseHas('rsvps', [
            'wedding_id' => $wedding->id,
            'email' => 'ada@example.com',
            'guests' => 2,
        ]);
    }

    public function test_guest_cannot_rsvp_to_an_unpublished_wedding(): void
    {
        $wedding = Wedding::factory()->create();

        $this->postJson('/api/wedding/'.$wedding->slug.'/rsvp', [
            'name' => 'Ada Guest',
            'email' => 'ada@example.com',
            'attendance' => 'yes',
        ])->assertNotFound();
    }

    public function test_owner_can_view_rsvp_inbox(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->published()->create(['user_id' => $owner->id]);
        Rsvp::create([
            'wedding_id' => $wedding->id,
            'name' => 'Ada Guest',
            'email' => 'ada@example.com',
            'attendance' => 'yes',
            'guests' => 2,
        ]);

        $this->actingAs($owner)
            ->get('/'.$wedding->slug.'/rsvp-manager')
            ->assertOk()
            ->assertSee('Ada Guest');
    }

    public function test_owner_can_save_wedding_card_theme(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->postJson('/api/weddings/'.$wedding->slug.'/card', [
                'theme' => 'signature',
            ])
            ->assertOk();

        $this->assertDatabaseHas('wedding_cards', [
            'wedding_id' => $wedding->id,
            'theme' => 'signature',
        ]);
    }

    public function test_publish_creates_a_pending_payment(): void
    {
        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'data' => [
                    'authorization_url' => 'https://paystack.test/pay',
                    'reference' => 'ref_test_1',
                ],
            ], 200),
        ]);

        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->post(route('weddings.publish', $wedding->slug), ['plan' => 'basic'])
            ->assertRedirect('https://paystack.test/pay');

        $this->assertDatabaseHas('payments', [
            'wedding_id' => $wedding->id,
            'reference' => 'ref_test_1',
            'status' => 'pending',
            'amount' => 10000,
        ]);
    }

    public function test_paystack_webhook_rejects_invalid_signature(): void
    {
        $this->postJson('/payments/paystack/webhook', [
            'event' => 'charge.success',
            'data' => [],
        ], [
            'x-paystack-signature' => 'invalid',
        ])->assertStatus(401);
    }
}
