<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    /**
     * Uji API Login menghasilkan token bearer
     */
    public function test_api_login_returns_token(): void
    {
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create(['password' => bcrypt('password')]);
        }

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'user' => ['id', 'name', 'email', 'role'],
                         'token',
                         'token_type'
                     ]
                 ]);
    }

    /**
     * Uji API GET /api/shipments dengan token otentikasi
     */
    public function test_api_can_list_shipments(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/shipments');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data',
                     'meta' => ['current_page', 'last_page', 'per_page', 'total']
                 ]);
    }

    /**
     * Uji Customer TIDAK BOLEH mengakses shipment customer lain via API (403 Forbidden)
     */
    public function test_customer_cannot_access_other_customers_shipment_via_api(): void
    {
        $customer1 = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);
        $customer2 = User::where('role', 'customer')->where('id', '!=', $customer1->id)->first() ?? User::factory()->create(['role' => 'customer']);

        $shipment1 = Shipment::where('customer_id', $customer1->id)->first();

        if ($shipment1) {
            // Customer 2 coba akses shipment milik customer 1
            Sanctum::actingAs($customer2);
            $response = $this->getJson("/api/shipments/{$shipment1->id}");

            $response->assertStatus(403);
        }
    }

    /**
     * Uji Operator dapat membuat shipment via API (POST /api/shipments)
     */
    public function test_operator_can_create_shipment_via_api(): void
    {
        $operator = User::where('role', 'logistics_operator')->first() ?? User::factory()->create(['role' => 'logistics_operator']);
        $carrier = Carrier::first();
        $loc1 = Location::first();
        $loc2 = Location::skip(1)->first() ?? $loc1;
        $customer = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);

        Sanctum::actingAs($operator);

        $shipNum = 'API-SHP-' . uniqid();
        $response = $this->postJson('/api/shipments', [
            'shipment_number' => $shipNum,
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc1->id,
            'destination_id' => $loc2->id,
            'cargo_type' => 'API Microchip Delivery',
            'weight' => 120.5,
            'volume' => 2.1,
            'handling_instructions' => 'ESD Protected',
            'security_seal_number' => 'SEAL-API-001',
        ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Shipment berhasil dibuat.',
                 ]);

        $this->assertDatabaseHas('shipments', ['shipment_number' => $shipNum]);
    }

    /**
     * Uji validasi transisi status via API menolak loncatan status tidak valid
     */
    public function test_api_rejects_invalid_status_transition(): void
    {
        $operator = User::where('role', 'logistics_operator')->first() ?? User::factory()->create(['role' => 'logistics_operator']);
        $carrier = Carrier::first();
        $loc = Location::first();
        $customer = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);

        $shipment = Shipment::create([
            'shipment_number' => 'API-TRANS-' . uniqid(),
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc->id,
            'destination_id' => $loc->id,
            'cargo_type' => 'Status Test Cargo',
            'status' => 'CREATED',
        ]);

        Sanctum::actingAs($operator);

        // Coba loncat dari CREATED langsung ke DELIVERED (Harus 422 Unprocessable)
        $response = $this->patchJson("/api/shipments/{$shipment->id}", [
            'status' => 'DELIVERED',
        ]);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                 ]);
    }
}
