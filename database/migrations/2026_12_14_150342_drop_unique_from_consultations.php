<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A slot's booking history (declined/cancelled consultations) must not
        // block future bookings of the same slot, so slot_id is indexed only.
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropUnique(['slot_id']);
            $table->index('slot_id');
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropIndex(['slot_id']);
            $table->unique('slot_id');
        });
    }
};
