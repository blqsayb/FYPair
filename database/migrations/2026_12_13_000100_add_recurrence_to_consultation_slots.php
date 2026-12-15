<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_slots', function (Blueprint $table) {
            $table->string('recurrence', 20)->nullable()->after('mode');      // null = ad-hoc one-off, 'weekly' = recurring
            $table->unsignedTinyInteger('day_of_week')->nullable()->after('recurrence'); // 0=Sun … 6=Sat (template anchor)
            $table->date('week_start')->nullable()->after('day_of_week');    // concrete week this generated slot belongs to
        });
    }

    public function down(): void
    {
        Schema::table('consultation_slots', function (Blueprint $table) {
            $table->dropColumn(['recurrence', 'day_of_week', 'week_start']);
        });
    }
};
