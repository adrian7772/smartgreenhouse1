<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('suhu_readings', function (Blueprint $table) {
        $table->index('created_at');
    });
    Schema::table('humidity_readings', function (Blueprint $table) {
        $table->index('created_at');
    });
    Schema::table('cahaya_readings', function (Blueprint $table) {
        $table->index('created_at');
    });
    Schema::table('kelembapan_tanah_readings', function (Blueprint $table) {
        $table->index('created_at');
    });

    Schema::table('actuator_logs', function (Blueprint $table) {
        $table->index('created_at');
    });
}

public function down(): void
{
    Schema::table('suhu_readings', fn (Blueprint $t) => $t->dropIndex(['created_at']));
    Schema::table('humidity_readings', fn (Blueprint $t) => $t->dropIndex(['created_at']));
    Schema::table('cahaya_readings', fn (Blueprint $t) => $t->dropIndex(['created_at']));
    Schema::table('kelembapan_tanah_readings', fn (Blueprint $t) => $t->dropIndex(['created_at']));
    Schema::table('actuator_logs', fn (Blueprint $t) => $t->dropIndex(['created_at']));
}

};
