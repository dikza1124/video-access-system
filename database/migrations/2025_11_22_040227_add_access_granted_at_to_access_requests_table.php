<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccessGrantedAtToAccessRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('access_requests', function (Blueprint $table) {
            // Waktu akses diberikan
            $table->timestamp('access_granted_at')->nullable()->after('status');

            // Waktu akses habis (maksimal 2 jam)
            $table->timestamp('expires_at')->nullable()->after('access_granted_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('access_requests', function (Blueprint $table) {
            $table->dropColumn(['access_granted_at', 'expires_at']);
        });
    }
}
