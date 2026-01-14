<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sg_notification_reads', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('notification_id')->index();
            $table->unsignedBigInteger('user_id')->index();

            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['notification_id', 'user_id']);

            // FK optional (kalau tabel users standar)
            $table->foreign('notification_id')->references('id')->on('sg_notifications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sg_notification_reads');
    }
};
