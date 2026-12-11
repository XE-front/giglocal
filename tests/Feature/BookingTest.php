<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Gig;
use App\Models\GigsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function gig(array $attributes = []): Gig
    {
        $category = new GigsCategory;
        $category->forceFill(['name' => 'Cleaning Services'])->save();

        return Gig::create($attributes + [
            'user_id' => User::factory()->create()->id,
            'category_id' => $category->id,
            'title' => 'Cleaning',
            'description' => 'Test gig',
            'price' => 100,
            'price_type' => 'per hour',
            'status' => 'active',
            'post_status' => 'posted',
        ]);
    }

    public function test_a_customer_can_request_a_booking_once_and_the_owner_can_accept_it()
    {
        $gig = $this->gig();
        $customer = User::factory()->create();
        $request = ['date' => Booking::today(), 'message' => 'Morning please'];

        $this->actingAs($customer)->post(route('bookings.store', $gig), $request)
            ->assertRedirect(route('booking-list'));
        $this->post(route('bookings.store', $gig), $request)->assertSessionHasErrors('date');
        $this->assertSame(1, Booking::count());

        $booking = Booking::first();
        $this->actingAs($gig->user)->patch(route('bookings.respond', $booking), ['status' => 'accepted']);
        $this->assertSame('accepted', $booking->refresh()->status);

        // A request can only be answered once.
        $this->patch(route('bookings.respond', $booking), ['status' => 'declined'])->assertStatus(409);

        $this->actingAs($customer)->get(route('booking-list'))
            ->assertInertia(fn ($page) => $page->has('sent', 1)->has('received', 0)->where('sent.0.status', 'accepted'));
    }

    public function test_only_the_gig_owner_can_answer_a_request()
    {
        $gig = $this->gig();
        $customer = User::factory()->create();
        $this->actingAs($customer)->post(route('bookings.store', $gig), ['date' => Booking::today()]);
        $booking = Booking::first();

        $this->patch(route('bookings.respond', $booking), ['status' => 'accepted'])->assertForbidden();
        $this->actingAs(User::factory()->create())
            ->patch(route('bookings.respond', $booking), ['status' => 'accepted'])
            ->assertForbidden();

        $this->assertSame('pending', $booking->refresh()->status);
    }

    public function test_own_hidden_and_too_early_bookings_are_refused()
    {
        $later = now()->addMonth()->toDateString();
        $gig = $this->gig(['availability' => $later]);

        $this->actingAs($gig->user)->post(route('bookings.store', $gig), ['date' => $later])->assertForbidden();

        $this->actingAs(User::factory()->create());
        $this->post(route('bookings.store', $gig), ['date' => Booking::today()])->assertSessionHasErrors('date');

        $gig->update(['status' => 'inactive']);
        $this->post(route('bookings.store', $gig), ['date' => $later])->assertNotFound();

        $this->assertSame(0, Booking::count());
    }
}
