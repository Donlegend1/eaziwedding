<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Models\User;
use App\Models\Wedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductCleanupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_create_wedding_uses_live_schema_and_custom_slug(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('weddings.store'), [
                'groom_name' => 'Tunde',
                'bride_name' => 'Bisi',
                'wedding_date' => now()->addMonth()->format('Y-m-d'),
                'white_venue' => 'Lekki Gardens',
                'slogan' => 'Forever starts here',
                'slug' => 'tunde-bisi-forever',
                'whatsapp_phone' => '08012345678',
            ])
            ->assertRedirect(route('weddings.index'));

        $this->assertDatabaseHas('weddings', [
            'user_id' => $user->id,
            'white_venue' => 'Lekki Gardens',
            'venue_name' => 'Lekki Gardens',
            'slogan' => 'Forever starts here',
            'slug' => 'tunde-bisi-forever',
            'whatsapp_phone' => '2348012345678',
        ]);
    }

    public function test_reserved_slug_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/user/weddings/create')
            ->post(route('weddings.store'), [
                'groom_name' => 'Tunde',
                'bride_name' => 'Bisi',
                'wedding_date' => now()->addMonth()->format('Y-m-d'),
                'slug' => 'admin',
            ])
            ->assertRedirect('/user/weddings/create')
            ->assertSessionHasErrors('slug');
    }

    public function test_duplicate_generated_slug_gets_a_suffix(): void
    {
        $user = User::factory()->create();
        $date = now()->addMonth()->format('Y-m-d');

        Wedding::factory()->create([
            'user_id' => $user->id,
            'groom_name' => 'Tunde',
            'bride_name' => 'Bisi',
            'wedding_date' => $date,
            'slug' => 'tunde-and-bisi-'.$date,
        ]);

        $this->actingAs($user)
            ->post(route('weddings.store'), [
                'groom_name' => 'Tunde',
                'bride_name' => 'Bisi',
                'wedding_date' => $date,
            ])
            ->assertRedirect(route('weddings.index'));

        $this->assertDatabaseHas('weddings', [
            'slug' => 'tunde-and-bisi-'.$date.'-2',
        ]);
    }

    public function test_owner_can_delete_their_wedding(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->delete(route('weddings.destroy', $wedding->slug))
            ->assertRedirect(route('weddings.index'));

        $this->assertDatabaseMissing('weddings', ['id' => $wedding->id]);
    }

    public function test_contact_form_sends_mail(): void
    {
        Mail::fake();

        $this->postJson(route('contact.submit'), [
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'subject' => 'General Inquiry',
            'message' => 'Hello from a couple.',
        ])->assertOk()->assertJson(['success' => true]);

        Mail::assertSent(ContactMessage::class);
    }

    public function test_dead_couple_pages_are_gone(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get('/'.$wedding->slug.'/gallery')
            ->assertNotFound();

        $this->actingAs($owner)
            ->get('/'.$wedding->slug.'/billing')
            ->assertNotFound();
    }

    public function test_published_api_includes_cover_photo_url(): void
    {
        $wedding = Wedding::factory()->published()->create([
            'cover_photo' => '/uploads/weddings/cover.png',
        ]);

        $response = $this->getJson('/api/wedding/'.$wedding->slug)
            ->assertOk()
            ->assertJsonPath('cover_photo', '/uploads/weddings/cover.png');

        $this->assertStringContainsString('uploads/weddings/cover.png', $response->json('cover_photo_url'));
    }

    public function test_preview_redirects_to_the_public_page(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get('/'.$wedding->slug.'/wedding/preview')
            ->assertRedirect('/'.$wedding->slug);
    }
}
