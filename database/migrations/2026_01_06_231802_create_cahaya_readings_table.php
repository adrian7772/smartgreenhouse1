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
    Schema::create('cahaya_readings', function (Blueprint $table) {
        $table->id();
        $table->decimal('value', 10, 2); // lux
        $table->timestamps(); // created_at = waktu data masuk
    });
}

public function down(): void
{
    Schema::dropIfExists('cahaya_readings');
}

};
