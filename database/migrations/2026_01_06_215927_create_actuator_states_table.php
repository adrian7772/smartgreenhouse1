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
    Schema::create('actuator_states', function (Blueprint $table) {
        $table->id();
        $table->string('device')->unique(); // fan|lamp|pump

        $table->enum('mode', ['auto', 'manual'])->default('auto');
        $table->boolean('manual_override')->default(false);

        $table->decimal('threshold', 8, 2)->default(0);
        $table->boolean('last_decision')->default(false);
        $table->boolean('is_on')->default(false);

        $table->enum('updated_by_type', ['admin', 'system'])->default('system');
        $table->unsignedBigInteger('updated_by_user_id')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actuator_states');
    }
};
