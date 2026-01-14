<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sg_notifications', function (Blueprint $table) {
            $table->id();

            // notifikasi bisa untuk user tertentu atau global (null)
            $table->unsignedBigInteger('user_id')->nullable()->index();

            $table->string('type')->index();          // contoh: sensor.stable, actuator.auto, actuator.changed
            $table->string('title');                  // judul singkat
            $table->text('message');                  // isi kalimat notifikasi
            $table->string('level')->default('info'); // info|warning|danger|success
            $table->json('meta')->nullable();         // data tambahan (device, value, threshold, dll)

            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sg_notifications');
    }
};
