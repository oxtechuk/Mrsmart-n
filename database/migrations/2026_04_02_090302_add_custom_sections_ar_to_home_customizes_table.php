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
        Schema::table('home_cutomizes', function (Blueprint $table) {
            $table->longText('custom_sections_ar')->nullable()->after('custom_sections');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_cutomizes', function (Blueprint $table) {
            $table->dropColumn('custom_sections_ar');
        });
    }
};
