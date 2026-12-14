<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 10)->nullable();
                $table->timestamps();
            });
        }

        if (DB::table('countries')->count() === 0) {
            DB::table('countries')->insert([
                ['name' => 'United Arab Emirates', 'code' => 'AE'],
                ['name' => 'Saudi Arabia', 'code' => 'SA'],
                ['name' => 'Kuwait', 'code' => 'KW'],
                ['name' => 'Qatar', 'code' => 'QA'],
                ['name' => 'Bahrain', 'code' => 'BH'],
                ['name' => 'Oman', 'code' => 'OM'],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
