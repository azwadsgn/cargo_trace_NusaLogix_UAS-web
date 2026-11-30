<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    /**
     * Uji Admin bisa mengakses admin dashboard
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::factory()->create(['role' => 'admin']);
        }

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Shipments by Status');
    }

    /**
     * Uji Customer tidak boleh mengakses halaman Admin
     */
    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::where('role', 'customer')->first();
        if (!$customer) {
            $customer = User::factory()->create(['role' => 'customer']);
        }

        $response = $this->actingAs($customer)->get('/admin/dashboard');
        $response->assertRedirect('/customer/dashboard');
    }

    /**
     * Uji Operator bisa mengakses dashboard dan buat shipment
     */
    public function test_operator_can_access_operator_dashboard(): void
    {
        $operator = User::where('role', 'logistics_operator')->first();
        if (!$operator) {
            $operator = User::factory()->create(['role' => 'logistics_operator']);
        }

        $response = $this->actingAs($operator)->get('/operator/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Operations Dashboard');
    }

    /**
     * Uji Customer hanya bisa melihat pengiriman miliknya dan tidak bisa melihat milik orang lain
     */
    public function test_customer_can_only_view_their_own_shipment(): void
    {
        $customer1 = User::where('role', 'customer')->first();
        $customer2 = User::where('role', 'customer')->where('id', '!=', $customer1->id)->first();

        // Ambil shipment milik customer1
        $shipment1 = Shipment::where('customer_id', $customer1->id)->first();

        if ($shipment1 && $customer2) {
            // Customer 1 bisa melihat shipment miliknya
            $response = $this->actingAs($customer1)->get("/customer/shipments/{$shipment1->id}/track");
            $response->assertStatus(200);

            // Customer 2 DILARANG (404/Abort) mengakses shipment milik customer 1
            $responseForbidden = $this->actingAs($customer2)->get("/customer/shipments/{$shipment1->id}/track");
            $responseForbidden->assertStatus(404);
        }
    }
}
