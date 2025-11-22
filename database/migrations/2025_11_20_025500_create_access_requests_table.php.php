<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccessRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('access_requests', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Relasi ke tabel videos
            $table->foreignId('video_id')
                  ->constrained('videos')
                  ->onDelete('cascade');

            // Status request (HARUS SAMA dengan Controller!)
            $table->enum('status', ['pending', 'approved', 'denied'])
                  ->default('pending');

            // Alasan pengajuan akses
            $table->string('reason')->nullable();

            // Waktu akses aktif (opsional)
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('access_requests');
    }
}
