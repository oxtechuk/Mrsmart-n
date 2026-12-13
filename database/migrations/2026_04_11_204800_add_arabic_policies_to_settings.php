<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArabicPoliciesToSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $row) {
            $row->text('privacy_policy_ar')->nullable();
            $row->text('refund_policy_ar')->nullable();
            $row->text('terms_conditions_ar')->nullable();
            $row->text('return_policy_ar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $row) {
            $row->dropColumn('privacy_policy_ar');
            $row->dropColumn('refund_policy_ar');
            $row->dropColumn('terms_conditions_ar');
            $row->dropColumn('return_policy_ar');
        });
    }
}
