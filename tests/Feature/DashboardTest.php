<?php

namespace Tests\Feature;

use App\Models\Gig;
use App\Models\GigsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_dashboard_counts_only_the_signed_in_users_gigs()
    {
        [$user, $other] = User::factory()->count(2)->create();
        $category = GigsCategory::forceCreate(['name' => 'Home Services']);

        foreach ([[$user, 'posted'], [$user, 'draft'], [$other, 'posted']] as [$owner, $postStatus]) {
            Gig::create([
                'user_id' => $owner->id,
                'category_id' => $category->id,
                'title' => 'Fix a faucet',
                'description' => 'Small plumbing jobs.',
                'price' => 200,
                'price_type' => 'per hour',
                'status' => 'active',
                'post_status' => $postStatus,
            ]);
        }

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('stats.activeGigs', 1)
                ->where('stats.drafts', 1)
                ->has('recentGigs', 2));
    }
}
