<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('access_requests', function (Blueprint $table) {

            if (!Schema::hasColumn('access_requests', 'status')) {
                $table->string('status')->default('pending');
            }

            if (!Schema::hasColumn('access_requests', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }

            if (!Schema::hasColumn('access_requests', 'expires_at')) {
                $table->timestamp('expires_at')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('access_requests', function (Blueprint $table) {
            $table->dropColumn(['status', 'approved_at', 'expires_at']);
        });
    }
};
