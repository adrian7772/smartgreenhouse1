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
    Schema::create('actuator_logs', function (Blueprint $table) {
        $table->id();

        $table->string('device');           // fan|lamp|pump
        $table->string('action');           // threshold_changed, mode_changed, etc.

        $table->json('from')->nullable();   // nilai sebelum
        $table->json('to')->nullable();     // nilai sesudah

        $table->enum('actor_type', ['admin', 'system'])->default('system');
        $table->unsignedBigInteger('actor_user_id')->nullable();
        $table->string('source')->nullable(); // manual|auto|frontend|esp32

        $table->timestamps();
        $table->index(['device', 'created_at']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actuator_logs');
    }
};
