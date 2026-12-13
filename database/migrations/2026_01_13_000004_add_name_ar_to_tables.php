<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'items',
            'categories',
            'subcategories',
            'chield_categories',
            'sub_child_categories',
            'grand_child_categories',
            'attributes',
            'attribute_options'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (!Schema::hasColumn($table->getTable(), 'name_ar')) {
                        $table->string('name_ar')->nullable()->after('name');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'items',
            'categories',
            'subcategories',
            'chield_categories',
            'sub_child_categories',
            'grand_child_categories',
            'attributes',
            'attribute_options'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (Schema::hasColumn($table->getTable(), 'name_ar')) {
                        $table->dropColumn('name_ar');
                    }
                });
            }
        }
    }
}
