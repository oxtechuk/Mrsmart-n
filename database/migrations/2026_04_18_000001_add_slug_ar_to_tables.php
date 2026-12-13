<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSlugArToTables extends Migration
{
    /**
     * جداول تحتاج slug عربي لـ SEO
     */
    protected $tables = [
        'items',
        'categories',
        'subcategories',
        'chield_categories',
        'sub_child_categories',
        'grand_child_categories',
        'pages',
        'posts',
        'brands',
    ];

    public function up()
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'slug_ar')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('slug_ar')->nullable()->after('slug');
                });
                // إضافة index منفصل لكل جدول بعد إنشاء العمود
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->unique('slug_ar', 'slug_ar_unique_' . $tableName);
                });
            }
        }
    }

    public function down()
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'slug_ar')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropUnique('slug_ar_unique_' . $tableName);
                    $table->dropColumn('slug_ar');
                });
            }
        }
    }
}
