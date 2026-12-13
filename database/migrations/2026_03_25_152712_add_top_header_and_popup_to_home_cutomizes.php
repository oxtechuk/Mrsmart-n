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
            $table->text('top_header')->nullable();
            $table->text('top_header_ar')->nullable();
            $table->text('popup')->nullable();
            $table->text('popup_ar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_cutomizes', function (Blueprint $table) {
            $table->dropColumn(['top_header', 'top_header_ar', 'popup', 'popup_ar']);
        });
    }
};
