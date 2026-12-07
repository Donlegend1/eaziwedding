<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin(): void
    {
        $this->get('/admin/home')->assertRedirect(route('login'));
    }

    public function test_couple_cannot_access_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/home')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_home(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/home')
            ->assertOk();
    }

    public function test_admin_user_delete_is_not_a_get_route(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/users/'.$user->id.'/delete')
            ->assertNotFound();
    }

    public function test_couple_only_sees_their_own_weddings(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $own = Wedding::factory()->create([
            'user_id' => $owner->id,
            'groom_name' => 'OwnGroom',
            'bride_name' => 'OwnBride',
        ]);
        $foreign = Wedding::factory()->create([
            'user_id' => $other->id,
            'groom_name' => 'OtherGroom',
            'bride_name' => 'OtherBride',
        ]);

        $this->actingAs($owner)
            ->get('/user/weddings')
            ->assertOk()
            ->assertSee($own->groom_name)
            ->assertDontSee($foreign->groom_name);
    }

    public function test_couple_cannot_edit_another_couples_wedding(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)
            ->get('/'.$wedding->slug.'/weddings/edit')
            ->assertForbidden();
    }

    public function test_guest_cannot_read_unpublished_wedding_api(): void
    {
        $wedding = Wedding::factory()->create();

        $this->getJson('/api/wedding/'.$wedding->slug)
            ->assertNotFound();
    }

    public function test_owner_can_read_unpublished_wedding_api(): void
    {
        $owner = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->getJson('/api/wedding/'.$wedding->slug)
            ->assertOk()
            ->assertJsonPath('slug', $wedding->slug);
    }

    public function test_guest_can_read_published_wedding_api(): void
    {
        $wedding = Wedding::factory()->published()->create();

        $this->getJson('/api/wedding/'.$wedding->slug)
            ->assertOk()
            ->assertJsonPath('slug', $wedding->slug);
    }

    public function test_guest_is_redirected_from_unpublished_public_page(): void
    {
        $wedding = Wedding::factory()->create();

        $this->get('/'.$wedding->slug)
            ->assertRedirect(route('weddings.unpublished'));
    }

    public function test_guest_cannot_publish_a_wedding(): void
    {
        $wedding = Wedding::factory()->create();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->post(route('weddings.publish', $wedding->slug))
            ->assertRedirect(route('login'));
    }

    public function test_couple_cannot_publish_another_couples_wedding(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $wedding = Wedding::factory()->create(['user_id' => $owner->id]);

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->actingAs($intruder)
            ->post(route('weddings.publish', $wedding->slug))
            ->assertForbidden();
    }

    public function test_create_wedding_ignores_publish_flags(): void
    {
        $user = User::factory()->create();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->actingAs($user)
            ->post(route('weddings.store'), [
                'groom_name' => 'Tunde',
                'bride_name' => 'Bisi',
                'wedding_date' => now()->addMonth()->format('Y-m-d'),
                'is_published' => '1',
                'plan' => 'premium',
                'payment_status' => 'success',
            ])
            ->assertRedirect('/user/weddings');

        $wedding = Wedding::first();

        $this->assertNotNull($wedding);
        $this->assertFalse((bool) $wedding->is_published);
        $this->assertSame('pending', $wedding->payment_status);
        $this->assertSame('basic', $wedding->plan);
        $this->assertSame($user->id, $wedding->user_id);
    }
}
