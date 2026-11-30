# 🌍 CargoTrace — Enterprise Multi-Modal Shipment Visibility & Logistics Intelligence Platform

[![Laravel 11](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![Leaflet.js](https://img.shields.io/badge/Leaflet-Interactive_GIS-199900?style=for-the-badge&logo=leaflet&logoColor=white)](https://leafletjs.com)
[![Tests Passing](https://img.shields.io/badge/Tests-100%25_Passing-10B981?style=for-the-badge&logo=checkmarx&logoColor=white)](https://phpunit.de)
[![REST API](https://img.shields.io/badge/REST_API-Sanctum_Secured-0EA5E9?style=for-the-badge&logo=postman&logoColor=white)](https://laravel.com/docs/sanctum)

---

## 📌 Executive Summary & Problem Statement

Global freight logistics often suffers from **fragmented tracking information, opaque delay attribution, and siloed communication** across ocean vessels, air cargo flights, and intermodal inland trucking. Shippers and operations managers struggle with blind spots when cargo faces customs holds, adverse marine weather, or route deviations.

**CargoTrace** is an enterprise-grade, multi-modal shipment tracking and logistics management system built with **Laravel 11**. It provides real-time global cargo visibility, automated lifecycle progression, deterministic delay detection, IoT telematics integration, real-time weather monitoring via Open-Meteo API, bi-directional live currency conversion for international freight valuation, and a token-authenticated RESTful API.

---

## 🚀 Key Architectural & Functional Highlights

### 1. Multi-Modal Lifecycle State Machine
Strict status transition validation ensuring cargo follows realistic operational progressions:
$$\text{CREATED} \longrightarrow \text{BOOKED} \longrightarrow \text{PICKED\_UP} \longrightarrow \text{IN\_TRANSIT} \longrightarrow \text{DELIVERED}$$
- **Terminal State Enforcement:** Once a shipment reaches `DELIVERED`, it becomes immutable and cannot be reverted or altered.
- **Automated Event Sourcing:** Every status change generates an indelible timestamped `tracking_events` audit record with GPS coordinates and actor attribution.

### 2. Deterministic Delay & Exception Rules
- An automated business rule marks shipments as **Delayed** (`is_delayed = true`) whenever the calculated `estimated_delivery` precedes current operational timestamps during `IN_TRANSIT`.
- Severity-graded exception logging (`LOW`, `MEDIUM`, `HIGH`) for events such as `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, and `MISROUTED`.

### 3. Interactive GIS Map with Real-Time Vehicle Markers
- Built using **Leaflet.js** and high-resolution Google Hybrid Satellite / OpenStreetMap vector layers.
- Differentiates vehicles by transport modality with dedicated pulsing icons:
  - ✈️ **Air Cargo** (Boeing 777F / Airbus A330-200F flights)
  - 🚢 **Ocean Container Carriers** (Ultra Large Container Vessels / Maersk / MSC)
  - 🚛 **Inland Freight Trucks** (Intermodal heavy logistics haulers)
- Interactive popups showcasing live speed, heading, ambient temperature, humidity, and battery status.

### 4. Real-Time External API Integrations
- **Open-Meteo Global Marine & Atmospheric API:** Fetches live weather conditions (temperature, wind velocity, humidity, barometric pressure) at key transit checkpoints and ocean ports.
- **Real-Time Currency Exchange & Freight Valuation:** Live FX conversion engine powering a two-way calculator (USD, IDR, EUR, SGD, CNY, JPY, MYR) with automatic inverted rate quotation.

### 5. IoT Sensor Telemetry
- Cold-chain and high-value cargo monitoring simulating containerized sensor probes (Temperature in °C, Relative Humidity in %, G-Force Impact Shock, and Battery Voltage).

---

## 🔐 Role-Based Access Control (RBAC) Matrix

The platform enforces multi-layered authorization via middleware and policy guards:

| Feature / Resource | Administrator (`admin`) | Logistics Operator (`operator`) | Customer (`customer`) |
| :--- | :---: | :---: | :---: |
| **Global Analytics Dashboard** | ✅ Full Access | ❌ Forbidden (403) | ❌ Forbidden (403) |
| **Operational Command Center** | ✅ Full Access | ✅ Full Access | ❌ Forbidden (403) |
| **Customer Tracking Portal** | ✅ Full Access | ✅ Read Only | ✅ Scoped to Own Cargo |
| **Shipment Creation & Status Update** | ✅ Permitted | ✅ Permitted | ❌ Forbidden (403) |
| **Shipment Deletion (Soft/Hard)** | ✅ Exclusive Permission | ❌ Forbidden (403) | ❌ Forbidden (403) |
| **Carriers & Hub Master Data** | ✅ Full CRUD | ❌ Forbidden (403) | ❌ Forbidden (403) |
| **Exception Logging & Resolution** | ✅ Full Management | ✅ Log & Investigate | ❌ Read Only (Self) |
| **Interactive Map & Live Telemetry**| ✅ Global Armada | ✅ Global Armada | ✅ Active Shipments |
| **Immutable System Audit Logs** | ✅ View Complete Trail | ❌ Forbidden (403) | ❌ Forbidden (403) |

---

## 🗄️ Relational Database Architecture

The system is normalized across 9 core tables:

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "places/owns"
    USERS ||--o{ AUDIT_LOGS : "triggers"
    CARRIERS ||--o{ SHIPMENTS : "operates"
    LOCATIONS ||--o{ SHIPMENTS : "origin"
    LOCATIONS ||--o{ SHIPMENTS : "destination"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "records"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "encounters"
    SHIPMENTS ||--o{ SENSOR_LOGS : "telemetry"

    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, operator, customer"
        timestamps created_at
    }

    CARRIERS {
        bigint id PK
        string name
        string code
        string phone
        string email
    }

    LOCATIONS {
        bigint id PK
        string name
        string city
        string country
        decimal latitude
        decimal longitude
    }

    SHIPMENTS {
        bigint id PK
        string shipment_number UK
        foreignId customer_id FK
        foreignId carrier_id FK
        foreignId origin_id FK
        foreignId destination_id FK
        enum status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED"
        dateTime estimated_delivery
        dateTime actual_delivery
        boolean is_delayed
        text delay_reason
    }

    TRACKING_EVENTS {
        bigint id PK
        foreignId shipment_id FK
        string event_type
        dateTime event_timestamp
        string location_name
        decimal latitude
        decimal longitude
        text description
        foreignId created_by FK
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        foreignId shipment_id FK
        enum exception_type "CUSTOMS_HOLD, WEATHER_DELAY, etc."
        enum severity "LOW, MEDIUM, HIGH"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        text notes
        dateTime detected_at
        dateTime resolved_at
    }

    SENSOR_LOGS {
        bigint id PK
        foreignId shipment_id FK
        decimal temperature
        decimal humidity
        decimal battery_level
        dateTime recorded_at
    }

    AUDIT_LOGS {
        bigint id PK
        foreignId user_id FK
        string action
        string entity_type
        unsignedBigInteger entity_id
        text description
        timestamps created_at
    }
```

---

## 📡 RESTful API Specification (Sanctum Authenticated)

The platform exposes standardized JSON API endpoints under the `/api` namespace with Bearer Token authentication:

### 1. Authentication
- `POST /api/login` — Authenticate and receive Sanctum Bearer token.
- `POST /api/register` — Register a new Customer user.
- `POST /api/logout` — Revoke active token.
- `GET /api/user` — Fetch authenticated profile & role.

### 2. Shipments
- `GET /api/shipments` — List shipments (Admins/Operators receive all; Customers receive only their own). Supports `?status=IN_TRANSIT` & `?carrier_id=1` filters.
- `POST /api/shipments` — Create a new shipment (Admin & Operator only).
- `GET /api/shipments/{id}` — Retrieve comprehensive shipment details.
- `PUT/PATCH /api/shipments/{id}` — Update shipment & advance lifecycle status with state-machine validation.
- `DELETE /api/shipments/{id}` — Delete shipment (Admin exclusive).

### 3. Checkpoints & Exception Management
- `GET /api/shipments/{id}/tracking` — Timeline of tracking events.
- `POST /api/shipments/{id}/tracking` — Dispatch a new GPS checkpoint.
- `GET /api/shipments/{id}/exceptions` — List incidents linked to a cargo.
- `POST /api/shipments/{id}/exceptions` — Log operational disruption.
- `PATCH /api/exceptions/{id}` — Update exception resolution status.

### 4. Master Data
- `GET /api/carriers` — List logistics partners & fleet operators.
- `POST /api/carriers` — Register new carrier (Admin only).
- `GET /api/locations` — List logistics ports, airports, and distribution hubs.
- `POST /api/locations` — Register new hub (Admin only).

> 💡 **Postman Collection:** A fully configured collection `postman_collection.json` is included in the project root with pre-configured environments, headers, request bodies, and token variables.

---

## 🛠️ Tech Stack & Ecosystem

- **Framework:** Laravel 11.x (PHP 8.2+)
- **Architecture:** Model-View-Controller (MVC) + Service Layer + RESTful API
- **Authentication:** Laravel Breeze / Session Guards + Laravel Sanctum (Token Auth)
- **Database:** SQLite / MySQL with complete migrations and comprehensive seeders
- **Front-end UI:** Bootstrap 5.3 + Tailwind CSS utility integration + FontAwesome 6 Pro Icons
- **Data Visualizations:** Chart.js 4 (Bar Charts, Doughnut Gauges)
- **GIS Mapping:** Leaflet.js 1.9 + Google Hybrid Satellite Tiles + Custom SVG Markers
- **External APIs:** Open-Meteo Weather API + Live Currency Rates API
- **Testing:** PHPUnit / Pest PHP Feature & Unit Test Suite

---

## ⚡ Installation & Local Setup Guide

Follow these steps to deploy and run the project locally:

### 1. Prerequisites
- PHP >= 8.2 with `pdo`, `sqlite`, `curl`, `mbstring`, `openssl` extensions enabled.
- Composer >= 2.x
- Node.js >= 18.x & npm

### 2. Clone & Install Dependencies
```bash
# Clone the repository
git clone https://github.com/your-username/cargo-trace.git
cd cargo-trace

# Install PHP composer dependencies
composer install

# Install front-end npm dependencies
npm install
```

### 3. Environment Setup
```bash
# Duplicate example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Ensure `.env` database configuration matches your setup (SQLite default works out of the box):
```env
DB_CONNECTION=sqlite
# Database file will be auto-created in database/database.sqlite
```

### 4. Database Migration & Realistic Data Seeding
Run migrations and populate the database with comprehensive multi-modal demo data:
```bash
php artisan migrate:fresh --seed
```

### 5. Launch Local Development Servers
```bash
# Terminal 1: Run Laravel HTTP Server
php artisan serve

# Terminal 2: Run Front-end Vite Bundler
npm run dev
```

Visit the application at: **`http://127.0.0.1:8000`**

---

## 🔑 Pre-Seeded Demo Credentials

All accounts use the standardized password: **`password`**

| Role | Email Address | Access Scope |
| :--- | :--- | :--- |
| **System Administrator** | `admin@cargotrace.com` | Complete access to analytics, audit logs, carriers, and deletion |
| **Logistics Operator** | `operator@cargotrace.com` | Operations dashboard, shipment updates, checkpoint logging |
| **Corporate Customer** | `customer@cargotrace.com` | Personalized tracking portal scoped strictly to client cargo |

---

## 🧪 Automated Testing & Quality Assurance

CargoTrace includes an automated test suite verifying role authorization, shipment state transitions, and API contracts.

Run the test suite using PHPUnit via Artisan:
```bash
php artisan test
```

### Test Suite Summary:
```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response

   PASS  Tests\Feature\RoleAccessTest
  ✓ admin can access admin dashboard
  ✓ customer cannot access admin dashboard
  ✓ operator can access operator dashboard
  ✓ customer can only view their own shipment

   PASS  Tests\Feature\ShipmentApiTest
  ✓ api login returns token
  ✓ api can list shipments
  ✓ customer cannot access other customers shipment via api
  ✓ operator can create shipment via api
  ✓ api rejects invalid status transition

   PASS  Tests\Feature\ShipmentLifecycleTest
  ✓ valid status lifecycle progression
  ✓ terminal delivered status cannot be reverted
  ✓ delay rule detection

  Tests:    14 passed (47 assertions)
  Duration: 3.10s
```

---

## 📄 License & Academic Attribution

This project is submitted as the **Final Project (UAS)** for **Web Programming 2**.
Developed with pride by **Hype G12 / NusaLogix CargoTrace Team**.

All rights reserved © 2026.
