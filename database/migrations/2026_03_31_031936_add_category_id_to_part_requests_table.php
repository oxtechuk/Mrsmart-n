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
        Schema::table('part_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('city');
            $table->unsignedBigInteger('brand_id')->nullable()->change();
            $table->unsignedBigInteger('car_model_id')->nullable()->change();
            $table->unsignedBigInteger('year_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_requests', function (Blueprint $table) {
            $table->dropColumn('category_id');
            // Assuming they were required before, but changing back is tricky without knowing exact state.
            // Usually, making columns nullable is non-destructive.
        });
    }
};
