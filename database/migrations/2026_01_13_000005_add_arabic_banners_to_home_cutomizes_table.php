<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('home_cutomizes', function (Blueprint $blueprint) {
            $blueprint->text('hero_banner_ar')->nullable();
            $blueprint->text('banner_first_ar')->nullable();
            $blueprint->text('banner_secend_ar')->nullable();
            $blueprint->text('banner_third_ar')->nullable();
            $blueprint->text('home_page4_ar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('home_cutomizes', function (Blueprint $blueprint) {
            $blueprint->dropColumn([
                'hero_banner_ar',
                'banner_first_ar',
                'banner_secend_ar',
                'banner_third_ar',
                'home_page4_ar'
            ]);
        });
    }
};
