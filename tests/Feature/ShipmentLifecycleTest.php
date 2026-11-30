<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    /**
     * Uji alur status transisi yang valid: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
     */
    public function test_valid_status_lifecycle_progression(): void
    {
        $operator = User::where('role', 'logistics_operator')->first() ?? User::factory()->create(['role' => 'logistics_operator']);
        $carrier = Carrier::first();
        $loc1 = Location::first();
        $loc2 = Location::skip(1)->first() ?? $loc1;
        $customer = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);

        // 1. Buat shipment baru (Status: CREATED)
        $shipment = Shipment::create([
            'shipment_number' => 'TEST-LIFE-' . uniqid(),
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc1->id,
            'destination_id' => $loc2->id,
            'cargo_type' => 'Test Electronic Cargo',
            'status' => 'CREATED',
        ]);

        $this->assertEquals('CREATED', $shipment->status);

        // 2. Transisi CREATED -> BOOKED (Valid)
        $resBooked = $this->actingAs($operator)->post("/operator/shipments/{$shipment->id}/status", [
            'status' => 'BOOKED',
            'location_name' => 'Origin Hub',
        ]);
        $resBooked->assertSessionHas('success');
        $this->assertEquals('BOOKED', $shipment->fresh()->status);

        // 3. Transisi BOOKED -> PICKED_UP (Valid)
        $resPicked = $this->actingAs($operator)->post("/operator/shipments/{$shipment->id}/status", [
            'status' => 'PICKED_UP',
            'location_name' => 'Depo Container',
        ]);
        $resPicked->assertSessionHas('success');
        $this->assertEquals('PICKED_UP', $shipment->fresh()->status);

        // 4. Transisi PICKED_UP -> IN_TRANSIT (Valid)
        $resTransit = $this->actingAs($operator)->post("/operator/shipments/{$shipment->id}/status", [
            'status' => 'IN_TRANSIT',
            'location_name' => 'Tanjung Priok Port',
        ]);
        $resTransit->assertSessionHas('success');
        $this->assertEquals('IN_TRANSIT', $shipment->fresh()->status);

        // 5. Transisi IN_TRANSIT -> DELIVERED (Valid)
        $resDelivered = $this->actingAs($operator)->post("/operator/shipments/{$shipment->id}/status", [
            'status' => 'DELIVERED',
            'location_name' => 'Customer Receiving Hub',
        ]);
        $resDelivered->assertSessionHas('success');
        $this->assertEquals('DELIVERED', $shipment->fresh()->status);
    }

    /**
     * Uji status terminal DELIVERED tidak boleh diubah kembali
     */
    public function test_terminal_delivered_status_cannot_be_reverted(): void
    {
        $operator = User::where('role', 'logistics_operator')->first() ?? User::factory()->create(['role' => 'logistics_operator']);
        $carrier = Carrier::first();
        $loc = Location::first();
        $customer = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);

        $deliveredShipment = Shipment::create([
            'shipment_number' => 'TEST-TERM-' . uniqid(),
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc->id,
            'destination_id' => $loc->id,
            'cargo_type' => 'Delivered Electronics',
            'status' => 'DELIVERED',
        ]);

        // Coba balikkan status dari DELIVERED ke IN_TRANSIT (Harus ditolak)
        $response = $this->actingAs($operator)->post("/operator/shipments/{$deliveredShipment->id}/status", [
            'status' => 'IN_TRANSIT',
            'location_name' => 'Attempt Revert',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals('DELIVERED', $deliveredShipment->fresh()->status);
    }

    /**
     * Uji deteksi keterlambatan (Delay detection rule)
     */
    public function test_delay_rule_detection(): void
    {
        $customer = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::first();
        $loc = Location::first();

        // Kargo masih IN_TRANSIT tetapi expected_arrival sudah terlewati di masa lalu
        $delayedShipment = Shipment::create([
            'shipment_number' => 'TEST-DELAY-' . uniqid(),
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $loc->id,
            'destination_id' => $loc->id,
            'cargo_type' => 'Delayed Cargo',
            'status' => 'IN_TRANSIT',
            'expected_arrival' => Carbon::now()->subDays(2),
        ]);

        $isDelayed = $delayedShipment->status !== 'DELIVERED' 
            && $delayedShipment->expected_arrival 
            && Carbon::parse($delayedShipment->expected_arrival)->isPast();

        $this->assertTrue($isDelayed);
    }
}
