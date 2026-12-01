-- ========================================================
-- FULL DATABASE EXPORT (STRUCTURE & DATA) FOR MYSQL
-- Platform: CargoTrace (NusaLogix)
-- Destination: InfinityFree MySQL (sql103.infinityfree.com)
-- ========================================================

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

-- --------------------------------------------------------
-- Structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','logistics_operator','customer') NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'Administrator NusaLogix', 'admin@cargotrace.com', NULL, '$2y$12$aL2fLAQEb3WsIKrUtVRlD.UraoDKCV6yO/6HRpC8Usm1DQXqPXmAC', 'admin', NULL, '2026-11-14 08:56:53', '2026-11-27 16:40:46');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('2', 'Logistics Operator', 'operator@cargotrace.com', NULL, '$2y$12$5iIkdu1qTypwdUR6Q3n9Xu6vHLffYe.hF8mJhlEDCli5D3JNPk7jO', 'logistics_operator', NULL, '2026-11-14 08:56:53', '2026-11-14 08:56:53');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('3', 'Global Industries', 'customer@cargotrace.com', NULL, '$2y$12$oecvkcPc8VmXwqovbTqiS./hgMtp4h6uoKIFZU.5cq0gMDpLQfPMG', 'customer', NULL, '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('4', 'Tech Solutions Inc', 'tech@solutions.com', NULL, '$2y$12$1wUHkdjqM1bTC43i2OcdYe1HBsLbyTU7Rvw1M1KF3DKMl4DJwURrG', 'customer', NULL, '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('5', 'Retail Hub Global', 'retail@hub.com', NULL, '$2y$12$ogntKv3/7lsxfygLrlGBK.oeKg9VutXkyjQW2W.Kl3S4gI2.cta7C', 'customer', NULL, '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('7', 'Nation Electronic', 'electronic@nationcom', NULL, '$2y$12$lSE/uEcFbEs6mKACJfjZQOATDkVwCdw3u1X3E.p6nyq3cQGomlzoO', 'customer', NULL, '2026-11-30 09:37:17', '2026-11-30 09:37:17');

-- --------------------------------------------------------
-- Structure for table `password_reset_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `sessions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `sessions`
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('nvcqSgBucOI4rqKba9s1OAYPZwGwcqHtjsZS1slP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.2 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamoxbG80dEwxdjlvdVhJMDVBaTFsR3VPUTVvZ1BmVU1kMzFRVWVIdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', '1794648249');
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('lhqJ2xtliWnXj4Tk9lXrdfmuvl8uLvctdHBH3PTM', '1', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicGRkMnhhN05mOGttQzNicFlUTlBBQkROdjhMSDR2ZUM5QUFoRE1uZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImJlOGI3YjMzNTExMTU0NjllOGM5MjQ5NjBhMzdkN2E5Mzk3MGU4Yzg1OGZhNzhlYjQ3MGVjZDI2MDE5ODhhMzUiO30=', '1794654857');

-- --------------------------------------------------------
-- Structure for table `carriers`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `carriers`;
CREATE TABLE IF NOT EXISTS `carriers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carriers_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `carriers`
INSERT INTO `carriers` (`id`, `name`, `code`, `phone`, `email`, `created_at`, `updated_at`) VALUES ('1', 'FastShip', 'FS', '021123', 'info@fastship.com', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `carriers` (`id`, `name`, `code`, `phone`, `email`, `created_at`, `updated_at`) VALUES ('2', 'CargoPro', 'CP', '021456', 'info@cargopro.com', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `carriers` (`id`, `name`, `code`, `phone`, `email`, `created_at`, `updated_at`) VALUES ('3', 'Logistics Partners', 'LP', '021789', 'info@lp.com', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `carriers` (`id`, `name`, `code`, `phone`, `email`, `created_at`, `updated_at`) VALUES ('4', 'DHL Global Forwarding', 'DHL', '021-55504', 'freight@dhl.com', '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `carriers` (`id`, `name`, `code`, `phone`, `email`, `created_at`, `updated_at`) VALUES ('5', 'JNE Cargo Freight', 'JNE', '021-55505', 'cargo@jne.co.id', '2026-11-14 09:37:16', '2026-11-14 09:37:16');

-- --------------------------------------------------------
-- Structure for table `locations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `locations`;
CREATE TABLE IF NOT EXISTS `locations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `locations`
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('1', 'Jakarta Warehouse', 'Jakarta', 'Indonesia', '-6.2', '106.8', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('2', 'Singapore Hub', 'Singapore', 'Singapore', '1.35', '103.8', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('3', 'Rotterdam Port', 'Rotterdam', 'Netherlands', '51.9', '4.4', '2026-11-14 08:56:54', '2026-11-14 08:56:54');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('4', 'Port of Los Angeles', 'Los Angeles', 'United States', '33.7432', '-118.2673', '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('5', 'Chicago Intermodal Terminal', 'Chicago', 'United States', '41.8781', '-87.6298', '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('6', 'San Francisco Harbor Hub', 'San Francisco', 'United States', '37.7749', '-122.4194', '2026-11-14 09:37:16', '2026-11-14 09:37:16');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('7', 'Dallas Central Depot', 'Dallas', 'United States', '32.7767', '-96.797', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('8', 'New York Marine Terminal', 'New York', 'United States', '40.7128', '-74.006', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('9', 'Port of Miami', 'Miami', 'United States', '25.7617', '-80.1918', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('10', 'Tanjung Priok Gateway', 'Jakarta', 'Indonesia', '-6.1042', '106.8833', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('11', 'PSA Singapore Hub', 'Singapore', 'Singapore', '1.3521', '103.8198', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('12', 'Port of Rotterdam', 'Rotterdam', 'Netherlands', '51.9244', '4.4777', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('13', 'PSA Singapore Semiconductor Hub', 'Singapore', 'Singapore', '1.3521', '103.8198', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('14', 'Tanjung Priok Tech Logistics Gateway', 'Jakarta', 'Indonesia', '-6.1042', '106.8833', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('15', 'Silicon Valley Air Freight Terminal (SFO)', 'San Francisco', 'United States', '37.7749', '-122.4194', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('16', 'Port of Los Angeles Tech Terminal', 'Los Angeles', 'United States', '33.7432', '-118.2673', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('17', 'Chicago Intermodal Electronics Depot', 'Chicago', 'United States', '41.8781', '-87.6298', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('18', 'Dallas Data Center Logistics Hub', 'Dallas', 'United States', '32.7767', '-96.797', '2026-11-14 10:20:36', '2026-11-14 10:20:36');
INSERT INTO `locations` (`id`, `name`, `city`, `country`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES ('19', 'Port of Rotterdam European Tech Gateway', 'Rotterdam', 'Netherlands', '51.9244', '4.4777', '2026-11-14 10:20:36', '2026-11-14 10:20:36');

-- --------------------------------------------------------
-- Structure for table `shipments`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `shipments`;
CREATE TABLE IF NOT EXISTS `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `carrier_id` bigint(20) UNSIGNED NOT NULL,
  `origin_id` bigint(20) UNSIGNED NOT NULL,
  `destination_id` bigint(20) UNSIGNED NOT NULL,
  `cargo_type` varchar(255) NOT NULL,
  `handling_instructions` varchar(255) DEFAULT NULL,
  `security_seal_number` varchar(255) DEFAULT NULL,
  `weight` decimal(8,2) DEFAULT NULL,
  `volume` decimal(8,2) DEFAULT NULL,
  `expected_departure` datetime DEFAULT NULL,
  `expected_arrival` datetime DEFAULT NULL,
  `status` enum('CREATED','BOOKED','PICKED_UP','IN_TRANSIT','DELIVERED') NOT NULL DEFAULT 'CREATED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipments_shipment_number_unique` (`shipment_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `shipments`
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('1', 'SHP-2024-001284', '3', '1', '16', '17', 'AI Accelerator Chips & GPU Server Modules', '380.5', '4.2', '2026-11-09 11:23:06', '2026-11-13 11:23:06', 'IN_TRANSIT', '2026-11-14 08:56:54', '2026-11-14 11:23:06', 'ESD Protected, Climate-Controlled (18°C-22°C), Fragile Shock-Sensored', 'SEAL-TECH-89214');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('2', 'SHP-2024-00123', '4', '2', '15', '18', 'Semiconductor Wafers & 3nm Microchips', '210', '2.8', '2026-11-12 11:23:06', '2026-11-16 11:23:06', 'IN_TRANSIT', '2026-11-14 08:56:54', '2026-11-14 11:23:06', 'Anti-Static Moisture Vacuum Bag, High-Value Escort, No Inversion', 'SEAL-SEC-45091');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('3', 'SHP-2024-00122', '5', '3', '13', '14', '5G Enterprise Telecom Base Stations & Routers', '640.2', '8.5', '2026-11-11 11:23:06', '2026-11-15 11:23:06', 'IN_TRANSIT', '2026-11-14 08:56:54', '2026-11-14 11:23:06', 'Shock-Absorbing Palletized, Tamper-Proof Electronic Seal', 'SEAL-TEL-78120');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('4', 'SHP-2024-001281', '3', '1', '14', '13', 'Lithium-Ion Power Storage Modules (UN3480 Class 9)', '890', '6.5', '2026-11-11 11:23:06', '2026-11-16 11:23:06', 'IN_TRANSIT', '2026-11-14 09:37:17', '2026-11-14 11:23:06', 'IATA DGR Compliant, Thermal Monitored, Fire-Resistant Outer Pack', 'SEAL-BAT-11045');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('5', 'SHP-2024-001280', '3', '2', '13', '19', 'Precision Medical Imaging & Ultrasound Sensors', '450', '5', '2026-10-25 11:23:06', '2026-11-12 11:23:06', 'DELIVERED', '2026-11-14 09:37:17', '2026-11-14 11:23:06', 'High-Precision Calibration Required, Anti-Vibration Mounts', 'SEAL-MED-99201');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('7', 'SHP-2024-001289', '7', '1', '15', '13', 'Next-Gen AI Microprocessors & Quantum Sensors', '520', '5.2', '2026-11-28 10:05:23', '2026-12-02 10:05:23', 'IN_TRANSIT', '2026-11-30 10:05:23', '2026-11-30 10:05:23', 'ESD Safe, Shock Sensored, Climate Controlled (18C-22C)', 'SEAL-TEC-88910');
INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `status`, `created_at`, `updated_at`, `handling_instructions`, `security_seal_number`) VALUES ('8', 'SHP-2026-00007', '4', '4', '1', '8', 'Consumer Laptops & OLED Display Panels', '450', '2.4', '2026-11-30T10:16', '2026-12-03T10:16', 'DELIVERED', '2026-11-30 10:19:23', '2026-11-30 10:54:02', 'Anti-Static (ESD Safe), Shock Sensor Active', 'SEAL-TECH-40190');

-- --------------------------------------------------------
-- Structure for table `shipment_items`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `shipment_items`;
CREATE TABLE IF NOT EXISTS `shipment_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `weight` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `tracking_events`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tracking_events`;
CREATE TABLE IF NOT EXISTS `tracking_events` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `location_name` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_timestamp` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `tracking_events`
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('1', '1', 'CREATED', '2026-11-09 09:37:17', 'Port of Los Angeles Warehouse', '33.7432', '-118.2673', 'Paket resi dibuat dan didaftarkan ke sistem pergerakan kargo.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('2', '1', 'PICKED_UP', '2026-11-10 09:37:17', 'LA Logistics Rail Hub', '34.0522', '-118.2437', 'Kargo telah dimuat ke dalam kontainer kereta logistik.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('3', '1', 'IN_TRANSIT', '2026-11-12 09:37:17', 'Kansas City Transit Crossing', '39.0997', '-94.5786', 'Kargo melintas checkpoint tengah negara menuju Chicago.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('4', '2', 'CREATED', '2026-11-12 09:37:17', 'San Francisco Harbor Hub', '37.7749', '-122.4194', 'Resi kargo diterbitkan oleh operator.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('5', '2', 'IN_TRANSIT', '2026-11-13 21:37:17', 'Phoenix Logistics Depot', '33.4484', '-112.074', 'Truk ekspedisi singgah untuk pergantian driver dan inspeksi berkala.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('7', '4', 'CREATED', '2026-11-11 09:37:17', 'Tanjung Priok Gateway', '-6.1042', '106.8833', 'Kargo masuk ke terminal peti kemas Tanjung Priok.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('8', '4', 'IN_TRANSIT', '2026-11-14 01:37:17', 'Selat Malaka Transit Zone', '0.7893', '104.1234', 'Kapal kargo sedang melintasi jalur laut Selat Malaka menuju pelabuhan Singapura.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('9', '5', 'CREATED', '2026-10-25 09:37:17', 'PSA Singapore Hub', '1.3521', '103.8198', 'Kontainer terdaftar di pelabuhan muat Singapura.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('10', '5', 'DELIVERED', '2026-11-12 09:37:17', 'Port of Rotterdam', '51.9244', '4.4777', 'Kargo telah sampai dengan selamat dan diserahterimakan kepada consignee di Rotterdam.', '2', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('13', '3', 'CREATED', '2026-11-27 10:04:30', 'PSA Singapore Semiconductor Hub', '1.3521', '103.8198', 'Peralatan telekomunikasi 5G selesai verifikasi dokumen kepabeanan & sertifikasi SDPPI.', '2', '2026-11-30 10:04:30', '2026-11-30 10:04:30');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('14', '3', 'IN_TRANSIT', '2026-11-30 02:04:30', 'Koridor Maritim Selat Bangka (Laut Jawa)', '-2.15', '105.8', 'Kapal kargo bergerak di jalur laut Selat Bangka menuju Pelabuhan Tanjung Priok Jakarta.', '2', '2026-11-30 10:04:30', '2026-11-30 10:04:30');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('15', '7', 'CREATED', '2026-11-28 10:05:23', 'Silicon Valley Air Freight Terminal (SFO)', '37.7749', '-122.4194', 'Paket microchip AI diverifikasi dan teregistrasi untuk Nation Electronic.', '2', '2026-11-30 10:05:23', '2026-11-30 10:05:23');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('16', '7', 'IN_TRANSIT', '2026-11-30 04:05:23', 'Tokyo Narita Air Cargo Transit (Flight TX-802)', '35.772', '140.3929', 'Pesawat kargo mendarat di Narita Tokyo untuk refueling sebelum melanjutkan penerbangan ke Singapura.', '2', '2026-11-30 10:05:23', '2026-11-30 10:05:23');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('17', '8', 'CREATED', '2026-11-30 10:19:23', 'Jakarta Warehouse', '-6.2', '106.8', 'Resi kargo berhasil dibuat dalam sistem oleh operator.', '2', '2026-11-30 10:19:23', '2026-11-30 10:19:23');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('18', '8', 'BOOKED', '2026-11-30 10:22:07', 'Gudang Logistik Jakarta', NULL, NULL, 'Status diperbarui dari CREATED menjadi BOOKED oleh operator.', '2', '2026-11-30 10:22:07', '2026-11-30 10:22:07');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('19', '8', 'PICKED_UP', '2026-11-30 10:25:28', 'Gudang Penjemputan Kargo Jakarta', NULL, NULL, 'Status diperbarui dari BOOKED menjadi PICKED_UP oleh operator.', '2', '2026-11-30 10:25:28', '2026-11-30 10:25:28');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('20', '8', 'IN_TRANSIT', '2026-11-30 10:27:31', 'Terminal Keberangkatan Pelabuhan Tanjung Priok', NULL, NULL, 'Status diperbarui dari PICKED_UP menjadi IN_TRANSIT oleh operator.', '2', '2026-11-30 10:27:31', '2026-11-30 10:27:31');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('21', '8', 'CHECKPOINT', '2026-11-30T10:27', 'Terminal Keberangkatan Pelabuhan Tanjung Priok', '-2.15', '105.8', 'Kapal melaju 20 knots, sensor suhu kontainer stabil 20°C, segel aman.', '2', '2026-11-30 10:29:14', '2026-11-30 10:29:14');
INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `event_timestamp`, `location_name`, `latitude`, `longitude`, `description`, `created_by`, `created_at`, `updated_at`) VALUES ('22', '8', 'DELIVERED', '2026-11-30 10:54:02', 'New York Marine Terminal (New York)', '40.7128', '-74.006', 'Kargo telah resmi diserahkan dan diterima oleh pihak pemesan di tujuan akhir New York.', '2', '2026-11-30 10:54:02', '2026-11-30 11:04:39');

-- --------------------------------------------------------
-- Structure for table `shipment_exceptions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `shipment_exceptions`;
CREATE TABLE IF NOT EXISTS `shipment_exceptions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `exception_type` varchar(255) NOT NULL,
  `severity` varchar(255) NOT NULL,
  `notes` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'OPEN',
  `detected_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `shipment_exceptions`
INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `exception_type`, `severity`, `status`, `notes`, `detected_at`, `resolved_at`, `created_at`, `updated_at`) VALUES ('1', '1', 'WEATHER_DELAY', 'HIGH', 'RESOLVED', 'Badai salju ekstrem di kawasan Midwestern memperlambat pergerakan kereta kargo selama 24 jam.\n[Resolusi 2026-11-30 10:44]: Jalur rel kereta telah dibersihkan oleh unit rotary snowplow. Lokomotif kargo melanjutkan perjalanan menuju terminal transit', '2026-11-13 09:37:17', '2026-11-30 10:44:32', '2026-11-14 09:37:17', '2026-11-30 10:44:32');
INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `exception_type`, `severity`, `status`, `notes`, `detected_at`, `resolved_at`, `created_at`, `updated_at`) VALUES ('2', '4', 'PORT_CONGESTION', 'MEDIUM', 'RESOLVED', 'Antrean kepadatan dermaga kapal logistik di Pelabuhan Tanjung Priok serta verifikasi kepatuhan sertifikasi keselamatan baterai lithium UN3480 Class 9.\n[Resolusi 2026-11-30 10:40]: Kapal telah mendapat izin sandar di Dermaga 03. Proses bongkar muat kontainer sedang berlangsung.', '2026-11-28 08:47:00', '2026-11-30 10:40:57', '2026-11-30 08:47:00', '2026-11-30 10:40:57');
INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `exception_type`, `severity`, `status`, `notes`, `detected_at`, `resolved_at`, `created_at`, `updated_at`) VALUES ('3', '4', 'PORT_CONGESTION', 'LOW', 'RESOLVED', 'Terjadi kemacetan antrean kapal logistik di Pelabuhan Tanjung Priok\n[Resolusi 2026-11-30 10:40]: Kapal telah mendapat izin sandar di Dermaga 03. Proses bongkar muat kontainer sedang berlangsung.', '2026-11-30 10:38:29', '2026-11-30 10:40:51', '2026-11-30 10:38:29', '2026-11-30 10:40:51');

-- --------------------------------------------------------
-- Structure for table `notifications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `link_url` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT 'GENERAL',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `notifications`
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('1', '1', 'Weather/Route Delay: SHP-2024-001284', 'Terdeteksi delay di rute Chicago.', '1', '2026-11-27 15:00:55', '2026-11-27 15:10:29', '/admin/shipments/1', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('2', '1', 'Pengiriman Selesai: SHP-2024-001280', 'Kargo telah DELIVERED di Rotterdam.', '1', '2026-11-27 15:00:55', '2026-11-27 15:10:34', '/admin/shipments/5', 'DELIVERED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('3', '1', 'Live Radar: SHP-2024-001281', 'Armada kargo aktif bergerak di peta pelacakan.', '1', '2026-11-27 15:00:55', '2026-11-27 15:10:38', '/tracking/map?shipment_id=4', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('4', '3', 'Status Kargo: SHP-2024-001281', 'Kargo berstatus IN_TRANSIT menuju Singapore', '1', '2026-11-27 16:43:57', '2026-11-30 08:32:31', '/customer/shipments/4/track', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('5', '3', 'Status Kargo: SHP-2024-001280', 'Kargo berstatus DELIVERED menuju Rotterdam', '1', '2026-11-27 16:43:57', '2026-11-30 08:32:31', '/customer/shipments/5/track', 'DELIVERED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('6', '3', 'Kendala Rute: SHP-2024-001284', 'Peringatan delay di rute Chicago. Klik untuk cek linimasa.', '1', '2026-11-27 16:43:57', '2026-11-30 08:32:31', '/customer/shipments/1/track', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('7', '2', 'Kendala Operasional: SHP-2024-001284', 'Perlu tindakan update status & mitigasi delay.', '1', '2026-11-27 17:31:33', '2026-11-27 17:36:32', '/operator/shipments/1', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('8', '2', 'Perjalanan Kargo: SHP-2024-001284', 'Pantau navigasi posisi armada di rute laut/darat.', '1', '2026-11-27 17:31:33', '2026-11-27 17:36:46', '/tracking/map?shipment_id=1', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('9', '2', 'Checkpoint Kargo: SHP-2024-001281', 'Buka detail kargo untuk input checkpoint linimasa.', '1', '2026-11-27 17:31:33', '2026-11-27 17:42:17', '/operator/shipments/4', 'CHECKPOINT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('10', '4', 'Status Kargo: SHP-2024-00123', 'Kargo berstatus IN_TRANSIT menuju Dallas', '1', '2026-11-30 09:08:10', '2026-11-30 09:09:21', '/customer/shipments/2/track', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('12', '4', 'Kargo Baru Terdaftar: SHP-2026-00007', 'Pengiriman kargo Consumer Laptops & OLED Display Panels telah terdaftar dan menunggu proses berikutnya.', '0', '2026-11-30 10:19:23', '2026-11-30 10:19:23', '/customer/shipments/8/track', 'CREATED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('13', '1', 'Kargo Baru: SHP-2026-00007', 'Resi baru terdaftar untuk muatan Consumer Laptops & OLED Display Panels.', '0', '2026-11-30 10:19:23', '2026-11-30 10:19:23', '/admin/shipments/8', 'CREATED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('14', '2', 'Kargo Baru: SHP-2026-00007', 'Resi baru terdaftar untuk muatan Consumer Laptops & OLED Display Panels.', '0', '2026-11-30 10:19:23', '2026-11-30 10:19:23', '/operator/shipments/8', 'CREATED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('15', '4', 'Update Status: SHP-2026-00007', 'Status kargo Anda kini Telah Dikonfirmasi (BOOKED) di Gudang Logistik Jakarta.', '0', '2026-11-30 10:22:07', '2026-11-30 10:22:07', '/customer/shipments/8/track', 'BOOKED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('16', '1', 'Status SHP-2026-00007: BOOKED', 'Pengiriman telah berganti status dari CREATED ke BOOKED di Gudang Logistik Jakarta.', '0', '2026-11-30 10:22:07', '2026-11-30 10:22:07', '/admin/shipments/8', 'BOOKED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('17', '2', 'Status SHP-2026-00007: BOOKED', 'Pengiriman telah berganti status dari CREATED ke BOOKED di Gudang Logistik Jakarta.', '0', '2026-11-30 10:22:07', '2026-11-30 10:22:07', '/operator/shipments/8', 'BOOKED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('18', '4', 'Update Status: SHP-2026-00007', 'Status kargo Anda kini Telah Dijemput Armada (PICKED_UP) di Gudang Penjemputan Kargo Jakarta.', '0', '2026-11-30 10:25:28', '2026-11-30 10:25:28', '/customer/shipments/8/track', 'PICKED_UP');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('19', '1', 'Status SHP-2026-00007: PICKED_UP', 'Pengiriman telah berganti status dari BOOKED ke PICKED_UP di Gudang Penjemputan Kargo Jakarta.', '0', '2026-11-30 10:25:28', '2026-11-30 10:25:28', '/admin/shipments/8', 'PICKED_UP');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('20', '2', 'Status SHP-2026-00007: PICKED_UP', 'Pengiriman telah berganti status dari BOOKED ke PICKED_UP di Gudang Penjemputan Kargo Jakarta.', '0', '2026-11-30 10:25:28', '2026-11-30 10:25:28', '/operator/shipments/8', 'PICKED_UP');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('21', '4', 'Update Status: SHP-2026-00007', 'Status kargo Anda kini Sedang Dalam Perjalanan (IN_TRANSIT) di Terminal Keberangkatan Pelabuhan Tanjung Priok.', '0', '2026-11-30 10:27:31', '2026-11-30 10:27:31', '/customer/shipments/8/track', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('22', '1', 'Status SHP-2026-00007: IN_TRANSIT', 'Pengiriman telah berganti status dari PICKED_UP ke IN_TRANSIT di Terminal Keberangkatan Pelabuhan Tanjung Priok.', '0', '2026-11-30 10:27:31', '2026-11-30 10:27:31', '/admin/shipments/8', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('23', '2', 'Status SHP-2026-00007: IN_TRANSIT', 'Pengiriman telah berganti status dari PICKED_UP ke IN_TRANSIT di Terminal Keberangkatan Pelabuhan Tanjung Priok.', '0', '2026-11-30 10:27:31', '2026-11-30 10:27:31', '/operator/shipments/8', 'IN_TRANSIT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('24', '4', 'Checkpoint Baru: SHP-2026-00007', 'Kargo transit di Terminal Keberangkatan Pelabuhan Tanjung Priok: Kapal melaju 20 knots, sensor suhu kontainer stabil 20°C, segel aman.', '0', '2026-11-30 10:29:14', '2026-11-30 10:29:14', '/customer/shipments/8/track', 'CHECKPOINT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('25', '1', 'Posisi Kargo SHP-2026-00007', 'Checkpoint tercatat di Terminal Keberangkatan Pelabuhan Tanjung Priok: Kapal melaju 20 knots, sensor suhu kontainer stabil 20°C, segel aman.', '0', '2026-11-30 10:29:14', '2026-11-30 10:29:14', '/admin/shipments/8', 'CHECKPOINT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('26', '2', 'Posisi Kargo SHP-2026-00007', 'Checkpoint tercatat di Terminal Keberangkatan Pelabuhan Tanjung Priok: Kapal melaju 20 knots, sensor suhu kontainer stabil 20°C, segel aman.', '1', '2026-11-30 10:29:14', '2026-11-30 10:29:31', '/operator/shipments/8', 'CHECKPOINT');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('27', '3', 'Peringatan Kendala: SHP-2024-001281', '[PORT_CONGESTION] Terdeteksi kendala delay: Terjadi kemacetan antrean kapal logistik di Pelabuhan Tanjung Priok', '0', '2026-11-30 10:38:29', '2026-11-30 10:38:29', '/customer/shipments/4/track', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('28', '1', 'Kendala Kargo: SHP-2024-001281', 'Kendala tingkat LOW (PORT_CONGESTION): Terjadi kemacetan antrean kapal logistik di Pelabuhan Tanjung Priok', '0', '2026-11-30 10:38:29', '2026-11-30 10:38:29', '/admin/shipments/4', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('29', '2', 'Kendala Kargo: SHP-2024-001281', 'Kendala tingkat LOW (PORT_CONGESTION): Terjadi kemacetan antrean kapal logistik di Pelabuhan Tanjung Priok', '1', '2026-11-30 10:38:29', '2026-11-30 10:38:35', '/operator/shipments/4', 'EXCEPTION');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('30', '3', 'Kendala Selesai: SHP-2024-001281', 'Kendala [PORT_CONGESTION] telah berhasil diselesaikan oleh tim operasional. Kargo kembali bergerak normal.', '0', '2026-11-30 10:40:51', '2026-11-30 10:40:51', '/customer/shipments/4/track', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('31', '1', 'Kendala Selesai: SHP-2024-001281', 'Kendala PORT_CONGESTION pada resi SHP-2024-001281 telah ditandai RESOLVED.', '0', '2026-11-30 10:40:51', '2026-11-30 10:40:51', '/admin/shipments/4', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('32', '2', 'Kendala Selesai: SHP-2024-001281', 'Kendala PORT_CONGESTION pada resi SHP-2024-001281 telah ditandai RESOLVED.', '0', '2026-11-30 10:40:51', '2026-11-30 10:40:51', '/operator/shipments/4', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('33', '3', 'Kendala Selesai: SHP-2024-001281', 'Kendala [PORT_CONGESTION] telah berhasil diselesaikan oleh tim operasional. Kargo kembali bergerak normal.', '0', '2026-11-30 10:40:57', '2026-11-30 10:40:57', '/customer/shipments/4/track', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('34', '1', 'Kendala Selesai: SHP-2024-001281', 'Kendala PORT_CONGESTION pada resi SHP-2024-001281 telah ditandai RESOLVED.', '0', '2026-11-30 10:40:57', '2026-11-30 10:40:57', '/admin/shipments/4', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('35', '2', 'Kendala Selesai: SHP-2024-001281', 'Kendala PORT_CONGESTION pada resi SHP-2024-001281 telah ditandai RESOLVED.', '0', '2026-11-30 10:40:57', '2026-11-30 10:40:57', '/operator/shipments/4', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('36', '3', 'Kendala Selesai: SHP-2024-001284', 'Kendala [WEATHER_DELAY] telah berhasil diselesaikan oleh tim operasional. Kargo kembali bergerak normal.', '0', '2026-11-30 10:44:32', '2026-11-30 10:44:32', '/customer/shipments/1/track', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('37', '1', 'Kendala Selesai: SHP-2024-001284', 'Kendala WEATHER_DELAY pada resi SHP-2024-001284 telah ditandai RESOLVED.', '0', '2026-11-30 10:44:32', '2026-11-30 10:44:32', '/admin/shipments/1', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('38', '2', 'Kendala Selesai: SHP-2024-001284', 'Kendala WEATHER_DELAY pada resi SHP-2024-001284 telah ditandai RESOLVED.', '0', '2026-11-30 10:44:33', '2026-11-30 10:44:33', '/operator/shipments/1', 'RESOLVED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('39', '4', 'Update Status: SHP-2026-00007', 'Status kargo Anda kini Telah Sukses Terkirim (DELIVERED) di Kantor Pusat Penerima - SCBD Jakarta Selatan.', '0', '2026-11-30 10:54:02', '2026-11-30 10:54:02', '/customer/shipments/8/track', 'DELIVERED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('40', '1', 'Status SHP-2026-00007: DELIVERED', 'Pengiriman telah berganti status dari IN_TRANSIT ke DELIVERED di Kantor Pusat Penerima - SCBD Jakarta Selatan.', '0', '2026-11-30 10:54:02', '2026-11-30 10:54:02', '/admin/shipments/8', 'DELIVERED');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`, `updated_at`, `link_url`, `type`) VALUES ('41', '2', 'Status SHP-2026-00007: DELIVERED', 'Pengiriman telah berganti status dari IN_TRANSIT ke DELIVERED di Kantor Pusat Penerima - SCBD Jakarta Selatan.', '0', '2026-11-30 10:54:02', '2026-11-30 10:54:02', '/operator/shipments/8', 'DELIVERED');

-- --------------------------------------------------------
-- Structure for table `audit_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `audit_logs`
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('1', '1', 'SYSTEM_INIT', 'System', '1', 'Inisialisasi sistem CargoTrace dan registrasi parameter awal.', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('2', '2', 'CREATE_SHIPMENT', 'Shipment', '1', 'Operator menerbitkan resi pengiriman SHP-2024-001284 untuk Global Industries.', '2026-11-14 09:37:17', '2026-11-14 09:37:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('3', '1', 'EXPORT_SHIPMENTS', 'Shipment', '0', 'Admin mengekspor laporan kargo (5 baris) dalam format EXCEL', '2026-11-27 16:34:24', '2026-11-27 16:34:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('4', '1', 'EXPORT_SHIPMENTS', 'Shipment', '0', 'Admin mengekspor laporan kargo (5 baris) dalam format CSV', '2026-11-27 16:35:29', '2026-11-27 16:35:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('5', '2', 'EXPORT_OPERATIONAL_SHIPMENTS', 'Shipment', '0', 'Operator mengekspor laporan kargo operasional (5 baris) dalam format CSV', '2026-11-29 13:47:16', '2026-11-29 13:47:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('6', '2', 'EXPORT_OPERATIONAL_SHIPMENTS', 'Shipment', '0', 'Operator mengekspor laporan kargo operasional (5 baris) dalam format EXCEL', '2026-11-29 13:47:20', '2026-11-29 13:47:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('7', '1', 'DELETE_USER', 'User', '6', 'Admin menghapus pengguna: TecnoX Nation', '2026-11-30 09:49:41', '2026-11-30 09:49:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('8', '2', 'CREATE_SHIPMENT', 'Shipment', '8', 'Operator membuat resi pengiriman baru: SHP-2026-00007', '2026-11-30 10:19:23', '2026-11-30 10:19:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('9', '2', 'UPDATE_SHIPMENT_STATUS', 'Shipment', '8', 'Operator memperbarui status SHP-2026-00007 dari CREATED ke BOOKED', '2026-11-30 10:22:07', '2026-11-30 10:22:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('10', '2', 'UPDATE_SHIPMENT_STATUS', 'Shipment', '8', 'Operator memperbarui status SHP-2026-00007 dari BOOKED ke PICKED_UP', '2026-11-30 10:25:28', '2026-11-30 10:25:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('11', '2', 'UPDATE_SHIPMENT_STATUS', 'Shipment', '8', 'Operator memperbarui status SHP-2026-00007 dari PICKED_UP ke IN_TRANSIT', '2026-11-30 10:27:31', '2026-11-30 10:27:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('12', '2', 'ADD_TRACKING_EVENT', 'TrackingEvent', '8', 'Operator menambahkan checkpoint perjalanan di Terminal Keberangkatan Pelabuhan Tanjung Priok', '2026-11-30 10:29:14', '2026-11-30 10:29:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('13', '2', 'REPORT_EXCEPTION', 'ShipmentException', '4', 'Operator mencatat kendala [PORT_CONGESTION] pada resi SHP-2024-001281', '2026-11-30 10:38:29', '2026-11-30 10:38:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('14', '2', 'UPDATE_EXCEPTION', 'ShipmentException', '3', 'Status exception diubah menjadi RESOLVED', '2026-11-30 10:40:51', '2026-11-30 10:40:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('15', '2', 'UPDATE_EXCEPTION', 'ShipmentException', '2', 'Status exception diubah menjadi RESOLVED', '2026-11-30 10:40:57', '2026-11-30 10:40:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('16', '2', 'UPDATE_EXCEPTION', 'ShipmentException', '1', 'Status exception diubah menjadi RESOLVED', '2026-11-30 10:44:33', '2026-11-30 10:44:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `created_at`, `updated_at`) VALUES ('17', '2', 'UPDATE_SHIPMENT_STATUS', 'Shipment', '8', 'Operator memperbarui status SHP-2026-00007 dari IN_TRANSIT ke DELIVERED', '2026-11-30 10:54:02', '2026-11-30 10:54:02');

SET FOREIGN_KEY_CHECKS=1;


-- --------------------------------------------------------
-- Structure for table `cache` and `cache_locks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
