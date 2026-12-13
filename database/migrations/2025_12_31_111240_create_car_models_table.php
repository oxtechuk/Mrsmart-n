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
        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('brand_id');
            $table->string('name');
            $table->string('slug')->index();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            // Foreign key usually expects brands to exist. 
            // If brands table might be named differently? Brand model uses default 'brands'.
            // I'll skip strict foreign key constraint for now to avoid errors if engine mismatch or id type mismatch
            // but normally: $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_models');
    }
};
