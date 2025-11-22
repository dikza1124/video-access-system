<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideoAccessLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('video_access_logs', function (Blueprint $table) {
            $table->id();

            // Video yang diakses
            $table->foreignId('video_id')
                  ->constrained('videos')
                  ->onDelete('cascade');

            // User yang mengakses
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Waktu akses
            $table->timestamp('accessed_at')->useCurrent();

            // Opsional (jika ingin disimpan)
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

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
        Schema::dropIfExists('video_access_logs');
    }
}
