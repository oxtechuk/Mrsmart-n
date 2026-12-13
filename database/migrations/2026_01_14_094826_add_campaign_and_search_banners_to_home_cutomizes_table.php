<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('home_cutomizes', function (Blueprint $table) {
            $table->text('campaign_banner')->nullable();
            $table->text('campaign_banner_ar')->nullable();
            $table->text('search_banner')->nullable();
            $table->text('search_banner_ar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_cutomizes', function (Blueprint $table) {
            $table->dropColumn(['campaign_banner', 'campaign_banner_ar', 'search_banner', 'search_banner_ar']);
        });
    }
};
