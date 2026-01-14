<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('humidity_readings', function (Blueprint $table) {
            $table->id();
            $table->float('value');  // nilai kelembapan udara (%)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('humidity_readings');
    }
};
