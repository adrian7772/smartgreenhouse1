<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suhu_readings', function (Blueprint $table) {
            $table->id();
            $table->float('value');  // nilai suhu (°C)
            $table->timestamps();    // created_at = waktu data dicatat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suhu_readings');
    }
};
