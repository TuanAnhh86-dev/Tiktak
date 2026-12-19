<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AllPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_customer_pages_render_without_errors(): void
    {
        $this->get('/up')->assertOk();
        $this->get(route('login'))->assertOk()->assertSee('cinema-canvas');
        $this->get(route('register'))->assertOk()->assertSee('cinema-canvas');
        $this->get(route('password.request'))->assertOk()->assertSee('cinema-canvas');

        $customer = User::factory()->create(['role' => 'customer']);
        $event = Event::create([
            'title' => 'Dark Cinema Live',
            'slug' => 'dark-cinema-live',
            'category' => 'music',
            'city' => 'Hà Nội',
            'city_key' => 'hanoi',
            'venue' => 'Nhà hát Lớn',
            'starts_at' => now()->addDays(5),
            'cover_image' => 'images/events/test.jpg',
        ]);
        $event->ticketTypes()->create([
            'name' => 'VIP Standing',
            'price' => 500000,
            'quantity' => 10,
            'sold' => 0,
        ]);

        $order = Order::create([
            'code' => 'TX-SMOKE01',
            'user_id' => $customer->id,
            'total' => 500000,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(10),
            'idempotency_key' => (string) Str::uuid(),
        ]);

        $this->actingAs($customer)->get(route('dashboard', ['q' => 'Cinema']))
            ->assertOk()
            ->assertSee('cinema-ambient-poster')
            ->assertSee('value="Cinema"', false);

        $this->get(route('select-ticket', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('cinema-ambient-poster')
            ->assertSee('VIP Standing');

        $this->get(route('ticket-detail', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('cinema-screen-arc')
            ->assertSee('cinema-seat--vip');

        $this->get(route('payment.show', $order))
            ->assertOk()
            ->assertSee('data-hold-countdown', false);

        $this->get(route('my-tickets'))->assertOk();
        $this->get(route('transactions.index'))->assertOk();
    }

    public function test_admin_pages_render_without_errors(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::create([
            'title' => 'Admin Event',
            'slug' => 'admin-event',
            'category' => 'festival',
            'city' => 'TP. Hồ Chí Minh',
            'city_key' => 'hcm',
            'venue' => 'Vạn Phúc City',
            'starts_at' => now()->addDays(10),
            'cover_image' => 'images/events/test.jpg',
        ]);
        $event->ticketTypes()->create([
            'name' => 'Standard',
            'price' => 300000,
            'quantity' => 20,
            'sold' => 0,
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('cinema-canvas');
        $this->get(route('admin.events'))->assertOk();
        $this->get(route('admin.events.create'))->assertOk();
        $this->get(route('admin.events.edit', $event))->assertOk();
        $this->get(route('admin.orders'))->assertOk();
        $this->get(route('admin.orders.create'))->assertOk();
        $this->get(route('admin.customers'))->assertOk();
        $this->get(route('admin.qr-scan'))->assertOk();
    }

    public function test_vnpay_start_redirects_gracefully_when_unconfigured(): void
    {
        config(['services.vnpay.tmn_code' => '', 'services.vnpay.hash_secret' => '']);

        $customer = User::factory()->create(['role' => 'customer']);
        $order = Order::create([
            'code' => 'TX-NOCONF1',
            'user_id' => $customer->id,
            'total' => 200000,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(10),
            'idempotency_key' => (string) Str::uuid(),
        ]);

        $this->actingAs($customer)
            ->post(route('payment.vnpay.start', $order))
            ->assertRedirect(route('payment.show', $order))
            ->assertSessionHas('status');
    }

    public function test_registration_rejects_duplicate_email_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'tuananh@gmail.com']);

        $this->post(route('register.send-code'), [
            'name' => 'Tuan Anh',
            'email' => 'TuanAnh@GMAIL.COM',
        ])->assertSessionHasErrors('email');
    }
}
