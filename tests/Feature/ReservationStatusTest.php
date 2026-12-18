<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\RestaurantOwner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationStatusTest extends TestCase
{
    use RefreshDatabase;

    private $ownerA, $ownerB, $restaurantA, $restaurantB, $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->customer = Customer::create([
            'name' => 'C', 'username' => 'c', 'phone' => '1',
            'email' => 'c@example.com', 'password' => bcrypt('p'), 'firebase_uid' => 'uid',
        ]);
        [$this->ownerA, $this->restaurantA] = $this->makeOwnerWithRestaurant('a');
        [$this->ownerB, $this->restaurantB] = $this->makeOwnerWithRestaurant('b');
    }

    private function makeOwnerWithRestaurant(string $n): array
    {
        $owner = RestaurantOwner::create([
            'name' => "Owner $n", 'username' => "owner$n", 'phone' => '1',
            'email' => "owner$n@example.com", 'password' => bcrypt('p'),
            'password_confirmation' => 'x',
        ]);
        $restaurant = Restaurant::create([
            'name' => "R$n", 'ownerID' => $owner->id, 'description' => 'd', 'phone' => '1',
            'address' => 'a', 'offday' => 'Mon', 'cuisine' => 'c', 'ambiance' => 'a',
            'occasion' => 'o', 'requirement' => 'r', 'website_link' => 'http://x.test',
            'image' => 'x.jpg',
        ]);
        return [$owner, $restaurant];
    }

    private function reservation($restaurant, string $status = 'Pending'): Reservation
    {
        return Reservation::create([
            'customerID' => $this->customer->id, 'restaurantID' => $restaurant->id,
            'date' => '2026-12-31', 'time' => '19:00', 'numPax' => 2, 'status' => $status,
        ]);
    }

    private function update($owner, $id, $status)
    {
        return $this->actingAs($owner, 'restaurantOwner')
            ->postJson('/restaurantOwner/reservation/update', ['id' => $id, 'status' => $status]);
    }

    public function test_owner_can_approve_own_pending_reservation()
    {
        $r = $this->reservation($this->restaurantA);
        $this->update($this->ownerA, $r->id, 'Approve')->assertJson(['success' => true]);
        $this->assertSame('Approve', $r->fresh()->status);
    }

    public function test_processed_reservation_is_not_changed()
    {
        $r = $this->reservation($this->restaurantA, 'Approve');
        $this->update($this->ownerA, $r->id, 'Reject')->assertJson(['success' => false]);
        $this->assertSame('Approve', $r->fresh()->status);
    }

    public function test_unknown_reservation_returns_404()
    {
        $this->update($this->ownerA, 9999, 'Approve')->assertNotFound();
    }

    public function test_invalid_status_is_rejected()
    {
        $r = $this->reservation($this->restaurantA);
        $this->update($this->ownerA, $r->id, 'banana')->assertStatus(422);
        $this->assertSame('Pending', $r->fresh()->status);
    }

    public function test_owner_cannot_update_another_owners_reservation()
    {
        $r = $this->reservation($this->restaurantB);
        $this->update($this->ownerA, $r->id, 'Approve')->assertNotFound();
        $this->assertSame('Pending', $r->fresh()->status);
    }
}