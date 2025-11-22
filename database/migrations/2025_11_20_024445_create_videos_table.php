<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();

            // Judul video
            $table->string('title');

            // Deskripsi video (optional)
            $table->text('description')->nullable();

            // Lokasi file atau URL video
            $table->string('file_path');

            // Admin yang mengupload
            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');

            // Timestamp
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
        Schema::dropIfExists('videos');
    }
}
