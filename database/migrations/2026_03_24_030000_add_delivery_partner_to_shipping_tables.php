<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryPartnerToShippingTables extends Migration
{
    public function up()
    {
        // Add delivery_partner_id to states if not already present
        if (!Schema::hasColumn('states', 'delivery_partner_id')) {
            Schema::table('states', function (Blueprint $table) {
                $table->unsignedBigInteger('delivery_partner_id')->nullable();
            });
        }

        // Add delivery_partner_id to shipping_services
        if (!Schema::hasColumn('shipping_services', 'delivery_partner_id')) {
            Schema::table('shipping_services', function (Blueprint $table) {
                $table->unsignedBigInteger('delivery_partner_id')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::table('states', function (Blueprint $table) {
            if (Schema::hasColumn('states', 'delivery_partner_id')) {
                $table->dropColumn('delivery_partner_id');
            }
        });

        Schema::table('shipping_services', function (Blueprint $table) {
            if (Schema::hasColumn('shipping_services', 'delivery_partner_id')) {
                $table->dropColumn('delivery_partner_id');
            }
        });
    }
}
