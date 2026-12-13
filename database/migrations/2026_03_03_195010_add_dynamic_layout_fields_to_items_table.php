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
        Schema::table('items', function (Blueprint $table) {
            $table->string('estimated_delivery')->nullable();
            $table->string('shipped_from')->nullable();
            $table->json('delivery_partners')->nullable();
            $table->json('highlighted_features')->nullable();
            $table->string('sold_by_store')->nullable();
            $table->text('custom_return_policy')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn([
                'estimated_delivery',
                'shipped_from',
                'delivery_partners',
                'highlighted_features',
                'sold_by_store',
                'custom_return_policy'
            ]);
        });
    }
};
