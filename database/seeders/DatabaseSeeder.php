<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Pengguna (Role: Admin, Logistics Operator, Customer Teknologi)
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Sarah Johnson (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $operator = User::firstOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Michael Chen (Logistics Operator)',
                'password' => Hash::make('password'),
                'role' => 'logistics_operator',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'Global Tech Electronics Corp',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'tech@solutions.com'],
            [
                'name' => 'Silicon Nexus Semiconductor Ltd',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $customer3 = User::firstOrCreate(
            ['email' => 'retail@hub.com'],
            [
                'name' => 'Apex Micro Computing Devices',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // 2. Mitra Ekspedisi Khusus Kargo Berharga & Elektronik (Carriers)
        $carrier1 = Carrier::firstOrCreate(['code' => 'FS'], ['name' => 'FastShip Tech Express', 'phone' => '021-55501', 'email' => 'techops@fastship.com']);
        $carrier2 = Carrier::firstOrCreate(['code' => 'CP'], ['name' => 'CargoPro Secure Electronics Freight', 'phone' => '021-55502', 'email' => 'secure@cargopro.com']);
        $carrier3 = Carrier::firstOrCreate(['code' => 'LP'], ['name' => 'Logistics Partners High-Tech', 'phone' => '021-55503', 'email' => 'info@logpart.com']);
        $carrier4 = Carrier::firstOrCreate(['code' => 'DHL'], ['name' => 'DHL Global High-Tech Forwarding', 'phone' => '021-55504', 'email' => 'electronics@dhl.com']);
        $carrier5 = Carrier::firstOrCreate(['code' => 'JNE'], ['name' => 'JNE High-Value Electronics Cargo', 'phone' => '021-55505', 'email' => 'valuable@jne.co.id']);

        // 3. Titik Simpul Logistik Elektronik Global (Hub & Ports)
        $locSin = Location::firstOrCreate(['name' => 'PSA Singapore Semiconductor Hub'], ['city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.3521, 'longitude' => 103.8198]);
        $locJkt = Location::firstOrCreate(['name' => 'Tanjung Priok Tech Logistics Gateway'], ['city' => 'Jakarta', 'country' => 'Indonesia', 'latitude' => -6.1042, 'longitude' => 106.8833]);
        $locSF = Location::firstOrCreate(['name' => 'Silicon Valley Air Freight Terminal (SFO)'], ['city' => 'San Francisco', 'country' => 'United States', 'latitude' => 37.7749, 'longitude' => -122.4194]);
        $locLA = Location::firstOrCreate(['name' => 'Port of Los Angeles Tech Terminal'], ['city' => 'Los Angeles', 'country' => 'United States', 'latitude' => 33.7432, 'longitude' => -118.2673]);
        $locChi = Location::firstOrCreate(['name' => 'Chicago Intermodal Electronics Depot'], ['city' => 'Chicago', 'country' => 'United States', 'latitude' => 41.8781, 'longitude' => -87.6298]);
        $locDal = Location::firstOrCreate(['name' => 'Dallas Data Center Logistics Hub'], ['city' => 'Dallas', 'country' => 'United States', 'latitude' => 32.7767, 'longitude' => -96.7970]);
        $locRot = Location::firstOrCreate(['name' => 'Port of Rotterdam European Tech Gateway'], ['city' => 'Rotterdam', 'country' => 'Netherlands', 'latitude' => 51.9244, 'longitude' => 4.4777]);

        // 4. Data Kargo Elektronik Realistis
        // Shipment 1: SHP-2024-001284 (AI Acceleration Hardware & Server Modules)
        $shp1 = Shipment::updateOrCreate(
            ['shipment_number' => 'SHP-2024-001284'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $carrier1->id,
                'origin_id' => $locLA->id,
                'destination_id' => $locChi->id,
                'cargo_type' => 'AI Accelerator Chips & GPU Server Modules',
                'handling_instructions' => 'ESD Protected, Climate-Controlled (18°C-22°C), Fragile Shock-Sensored',
                'security_seal_number' => 'SEAL-TECH-89214',
                'weight' => 380.50,
                'volume' => 4.2,
                'expected_departure' => now()->subDays(5),
                'expected_arrival' => now()->subDay(), // Status: Delayed
                'status' => 'IN_TRANSIT',
            ]
        );

        if ($shp1->trackingEvents()->count() === 0) {
            TrackingEvent::create([
                'shipment_id' => $shp1->id,
                'event_type' => 'CREATED',
                'event_timestamp' => now()->subDays(5),
                'location_name' => 'Port of Los Angeles Tech Facility',
                'latitude' => 33.7432,
                'longitude' => -118.2673,
                'description' => 'Paket modul server AI terverifikasi segel anti-statis (ESD) dan teregistrasi di CargoTrace.',
                'created_by' => $operator->id,
            ]);

            TrackingEvent::create([
                'shipment_id' => $shp1->id,
                'event_type' => 'PICKED_UP',
                'event_timestamp' => now()->subDays(4),
                'location_name' => 'LA Climate-Controlled Logistics Hub',
                'latitude' => 34.0522,
                'longitude' => -118.2437,
                'description' => 'Kargo dimuat ke kontainer berventilasi khusus kontrol kelembaban udara.',
                'created_by' => $operator->id,
            ]);

            TrackingEvent::create([
                'shipment_id' => $shp1->id,
                'event_type' => 'IN_TRANSIT',
                'event_timestamp' => now()->subDays(2),
                'location_name' => 'Kansas City Transit Crossing',
                'latitude' => 39.0997,
                'longitude' => -94.5786,
                'description' => 'Inspeksi suhu sensor berkala: Suhu stabil 20.4°C, integritas segel utuh.',
                'created_by' => $operator->id,
            ]);
        }

        if ($shp1->exceptions()->count() === 0) {
            ShipmentException::create([
                'shipment_id' => $shp1->id,
                'exception_type' => 'WEATHER_DELAY',
                'severity' => 'HIGH',
                'status' => 'OPEN',
                'notes' => 'Badai salju ekstrem di Midwest memperlambat pergerakan kargo. Sistem pendingin/pemanas kontainer aktif menjaga suhu modul elektronik tetap optimal.',
                'detected_at' => now()->subDays(1),
            ]);
        }

        // Shipment 2: SHP-2024-00123 (Silicon Wafers & Microchips)
        $shp2 = Shipment::updateOrCreate(
            ['shipment_number' => 'SHP-2024-00123'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $carrier2->id,
                'origin_id' => $locSF->id,
                'destination_id' => $locDal->id,
                'cargo_type' => 'Semiconductor Wafers & 3nm Microchips',
                'handling_instructions' => 'Anti-Static Moisture Vacuum Bag, High-Value Escort, No Inversion',
                'security_seal_number' => 'SEAL-SEC-45091',
                'weight' => 210.00,
                'volume' => 2.8,
                'expected_departure' => now()->subDays(2),
                'expected_arrival' => now()->addDays(2),
                'status' => 'IN_TRANSIT',
            ]
        );

        if ($shp2->trackingEvents()->count() === 0) {
            TrackingEvent::create([
                'shipment_id' => $shp2->id,
                'event_type' => 'CREATED',
                'event_timestamp' => now()->subDays(2),
                'location_name' => 'Silicon Valley Air Gateway (SFO)',
                'latitude' => 37.7749,
                'longitude' => -122.4194,
                'description' => 'Pengiriman wafer semikonduktor dengan proteksi kantong hampa udara ESD diterbitkan.',
                'created_by' => $operator->id,
            ]);

            TrackingEvent::create([
                'shipment_id' => $shp2->id,
                'event_type' => 'IN_TRANSIT',
                'event_timestamp' => now()->subHours(12),
                'location_name' => 'Phoenix Logistics Depot',
                'latitude' => 33.4484,
                'longitude' => -112.0740,
                'description' => 'Pemeriksaan sensor guncangan (shock indicator) dinyatakan aman.',
                'created_by' => $operator->id,
            ]);
        }

        // Shipment 3: SHP-2024-00122 (5G Telecommunication Network Hardware)
        $shp3 = Shipment::updateOrCreate(
            ['shipment_number' => 'SHP-2024-00122'],
            [
                'customer_id' => $customer3->id,
                'carrier_id' => $carrier3->id,
                'origin_id' => $locSin->id,
                'destination_id' => $locJkt->id,
                'cargo_type' => '5G Enterprise Telecom Base Stations & Routers',
                'handling_instructions' => 'Shock-Absorbing Palletized, Tamper-Proof Electronic Seal',
                'security_seal_number' => 'SEAL-TEL-78120',
                'weight' => 640.20,
                'volume' => 8.5,
                'expected_departure' => now()->subDays(3),
                'expected_arrival' => now()->addDay(),
                'status' => 'IN_TRANSIT',
            ]
        );

        if ($shp3->trackingEvents()->count() === 0) {
            TrackingEvent::create([
                'shipment_id' => $shp3->id,
                'event_type' => 'CREATED',
                'event_timestamp' => now()->subDays(3),
                'location_name' => 'PSA Singapore Semiconductor Hub',
                'latitude' => 1.3521,
                'longitude' => 103.8198,
                'description' => 'Peralatan telekomunikasi 5G selesai verifikasi dokumen kepabeanan & sertifikasi SDPPI.',
                'created_by' => $operator->id,
            ]);
            TrackingEvent::create([
                'shipment_id' => $shp3->id,
                'event_type' => 'IN_TRANSIT',
                'event_timestamp' => now()->subHours(8),
                'location_name' => 'Koridor Maritim Selat Bangka (Laut Jawa)',
                'latitude' => -2.1500,
                'longitude' => 105.8000,
                'description' => 'Kapal kargo logistik bergerak di perairan Selat Bangka menuju Pelabuhan Tanjung Priok Jakarta.',
                'created_by' => $operator->id,
            ]);
        }

        // Shipment 4: SHP-2024-001281 (Lithium-Ion Battery Modules)
        $shp4 = Shipment::updateOrCreate(
            ['shipment_number' => 'SHP-2024-001281'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $carrier1->id,
                'origin_id' => $locJkt->id,
                'destination_id' => $locSin->id,
                'cargo_type' => 'Lithium-Ion Power Storage Modules (UN3480 Class 9)',
                'handling_instructions' => 'IATA DGR Compliant, Thermal Monitored, Fire-Resistant Outer Pack',
                'security_seal_number' => 'SEAL-BAT-11045',
                'weight' => 890.00,
                'volume' => 6.5,
                'expected_departure' => now()->subDays(6),
                'expected_arrival' => now()->subDays(2),
                'status' => 'IN_TRANSIT',
            ]
        );

        if ($shp4->exceptions()->count() === 0) {
            ShipmentException::create([
                'shipment_id' => $shp4->id,
                'exception_type' => 'PORT_CONGESTION',
                'severity' => 'MEDIUM',
                'status' => 'OPEN',
                'notes' => 'Antrean kepadatan dermaga kapal logistik di Pelabuhan Tanjung Priok serta verifikasi kepatuhan sertifikasi keselamatan baterai lithium UN3480 Class 9.',
                'detected_at' => now()->subDays(2),
            ]);
        }

        if ($shp4->trackingEvents()->count() === 0) {
            TrackingEvent::create([
                'shipment_id' => $shp4->id,
                'event_type' => 'CREATED',
                'event_timestamp' => now()->subDays(6),
                'location_name' => 'Tanjung Priok Tech Logistics Gateway',
                'latitude' => -6.1042,
                'longitude' => 106.8833,
                'description' => 'Paket baterai lithium teregistrasi dan diverifikasi sertifikat UN3480.',
                'created_by' => $operator->id,
            ]);
            TrackingEvent::create([
                'shipment_id' => $shp4->id,
                'event_type' => 'IN_TRANSIT',
                'event_timestamp' => now()->subDays(3),
                'location_name' => 'Dermaga Kontainer Tanjung Priok',
                'latitude' => -6.1010,
                'longitude' => 106.8900,
                'description' => 'Kapal kargo mengantre jadwal keberangkatan jalur laut akibat kepadatan arus dermaga pelabuhan.',
                'created_by' => $operator->id,
            ]);
        }

        // Shipment 5: SHP-2024-001280 (Medical Diagnostic Electronics - DELIVERED)
        $shp5 = Shipment::updateOrCreate(
            ['shipment_number' => 'SHP-2024-001280'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $carrier2->id,
                'origin_id' => $locSin->id,
                'destination_id' => $locRot->id,
                'cargo_type' => 'Precision Medical Imaging & Ultrasound Sensors',
                'handling_instructions' => 'High-Precision Calibration Required, Anti-Vibration Mounts',
                'security_seal_number' => 'SEAL-MED-99201',
                'weight' => 450.00,
                'volume' => 5.0,
                'expected_departure' => now()->subDays(20),
                'expected_arrival' => now()->subDays(2),
                'status' => 'DELIVERED',
            ]
        );

        // Audit Logs Inisialisasi
        AuditLog::firstOrCreate(
            ['action' => 'SYSTEM_INIT', 'entity_id' => 1],
            [
                'user_id' => $admin->id,
                'action' => 'SYSTEM_INIT',
                'entity_type' => 'System',
                'description' => 'Inisialisasi sistem CargoTrace untuk pelacakan rantai pasok kargo elektronik global.',
            ]
        );
    }
}
