<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('handling_instructions')->nullable()->after('cargo_type'); // ESD Safe, Temp-Controlled, Fragile
            $table->string('security_seal_number')->nullable()->after('handling_instructions'); // Nomor segel pengaman kargo berharga
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['handling_instructions', 'security_seal_number']);
        });
    }
};
