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
            $table->string('breadcrumb_image_home')->nullable()->after('breadcrumb_image');
            $table->string('breadcrumb_image_catalog')->nullable()->after('breadcrumb_image_home');
            $table->string('breadcrumb_image_brand')->nullable()->after('breadcrumb_image_catalog');
            $table->string('breadcrumb_image_contact')->nullable()->after('breadcrumb_image_brand');
            $table->string('breadcrumb_image_campaign')->nullable()->after('breadcrumb_image_contact');
            $table->string('breadcrumb_image_request_part')->nullable()->after('breadcrumb_image_campaign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['breadcrumb_image_home', 'breadcrumb_image_catalog', 'breadcrumb_image_brand', 'breadcrumb_image_contact', 'breadcrumb_image_campaign', 'breadcrumb_image_request_part']);
        });
    }
};
