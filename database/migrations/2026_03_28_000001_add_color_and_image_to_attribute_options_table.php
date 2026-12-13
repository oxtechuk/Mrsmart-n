<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColorAndImageToAttributeOptionsTable extends Migration
{
    public function up()
    {
        Schema::table('attribute_options', function (Blueprint $table) {
            $table->string('color', 20)->nullable()->after('stock');   // hex color e.g. #FF0000
            $table->string('image')->nullable()->after('color');       // variation image path
        });
    }

    public function down()
    {
        Schema::table('attribute_options', function (Blueprint $table) {
            $table->dropColumn(['color', 'image']);
        });
    }
}
