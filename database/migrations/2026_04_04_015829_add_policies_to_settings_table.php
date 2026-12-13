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
        Schema::table('settings', function (Blueprint $table) {
            $table->longText('privacy_policy')->nullable();
            $table->longText('refund_policy')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->longText('return_policy')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['privacy_policy', 'refund_policy', 'terms_conditions', 'return_policy']);
        });
    }
};
