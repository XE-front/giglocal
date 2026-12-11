<?php

namespace Tests\Feature;

use App\Models\Gig;
use App\Models\GigsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GigOwnershipTest extends TestCase
{
    use RefreshDatabase;

    private function gigFor(User $owner): Gig
    {
        return Gig::create([
            'user_id' => $owner->id,
            'category_id' => GigsCategory::forceCreate(['name' => 'Home Services'])->id,
            'title' => 'Original title',
            'description' => 'Small plumbing jobs.',
            'price' => 200,
            'price_type' => 'per hour',
            'status' => 'active',
            'post_status' => 'posted',
        ]);
    }

    private function changes(Gig $gig): array
    {
        return [
            'title' => 'Changed title',
            'category_id' => $gig->category_id,
            'description' => 'Changed.',
            'price' => 1,
            'price_type' => 'per day',
            'post_status' => 'posted',
        ];
    }

    public function test_owner_can_edit_and_update_their_gig()
    {
        $owner = User::factory()->create();
        $gig = $this->gigFor($owner);
        $this->actingAs($owner);

        $this->get(route('gigs.edit', $gig))->assertOk();
        $this->post(route('gigs.update', $gig), $this->changes($gig))->assertRedirect(route('my-gigs'));
        $this->assertSame('Changed title', $gig->refresh()->title);

        $this->post(route('gigs.update.draft', $gig), ['title' => 'Draft title'] + $this->changes($gig))->assertRedirect(route('my-gigs.drafts'));
        $this->assertSame('Draft title', $gig->refresh()->title);
    }

    public function test_other_users_cannot_edit_or_update_the_gig()
    {
        $gig = $this->gigFor(User::factory()->create());
        $this->actingAs(User::factory()->create());

        $this->get(route('gigs.edit', $gig))->assertForbidden();
        $this->post(route('gigs.update', $gig), $this->changes($gig))->assertForbidden();
        $this->post(route('gigs.update.draft', $gig), ['title' => 'Draft title'])->assertForbidden();

        $this->assertSame('Original title', $gig->refresh()->title);
        $this->assertSame('posted', $gig->post_status);
    }

    public function test_owner_can_pause_and_delete_their_gig()
    {
        $owner = User::factory()->create();
        $gig = $this->gigFor($owner);
        $this->actingAs($owner);

        $this->patch(route('gigs.status', $gig))->assertRedirect();
        $this->assertSame('inactive', $gig->refresh()->status);

        $this->delete(route('gigs.destroy', $gig))->assertRedirect();
        $this->assertModelMissing($gig);
    }

    public function test_other_users_cannot_pause_or_delete_the_gig()
    {
        $gig = $this->gigFor(User::factory()->create());
        $this->actingAs(User::factory()->create());

        $this->patch(route('gigs.status', $gig))->assertForbidden();
        $this->delete(route('gigs.destroy', $gig))->assertForbidden();

        $this->assertSame('active', $gig->refresh()->status);
    }

    public function test_browse_shows_only_live_gigs_without_private_details()
    {
        $owner = User::factory()->create();
        $this->gigFor($owner);
        $this->gigFor($owner)->update(['status' => 'inactive']);
        $this->gigFor($owner)->update(['post_status' => 'draft']);

        $this->actingAs(User::factory()->create())
            ->get(route('browse-gigs'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Browsing/BrowseGig')
                ->has('gigs', 1)
                ->missing('gigs.0.street')
                ->missing('gigs.0.email'));
    }

    public function test_editing_saves_the_status_and_replaces_the_old_photo()
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $gig = $this->gigFor($owner);
        $gig->update(['image' => 'gigs/old.jpg']);
        Storage::disk('public')->put('gigs/old.jpg', 'old');

        $this->actingAs($owner)->post(route('gigs.update', $gig), [
            'status' => 'inactive',
            'image' => UploadedFile::fake()->create('new.jpg', 10, 'image/jpeg'),
        ] + $this->changes($gig))->assertSessionHasNoErrors();

        $this->assertSame('inactive', $gig->refresh()->status);
        Storage::disk('public')->assertExists($gig->image);
        Storage::disk('public')->assertMissing('gigs/old.jpg');
    }

    public function test_an_empty_draft_shows_errors_instead_of_crashing()
    {
        $owner = User::factory()->create();
        $gig = $this->gigFor($owner);

        $this->actingAs($owner)
            ->post(route('gigs.update.draft', $gig), ['title' => ''])
            ->assertSessionHasErrors(['title', 'category_id', 'description', 'price']);
    }
}
