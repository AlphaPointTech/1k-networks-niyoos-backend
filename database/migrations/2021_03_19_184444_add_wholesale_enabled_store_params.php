<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWholesaleEnabledStoreParams extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_params', function (Blueprint $table) {
            $table->boolean('wholesaling')->default(0)->after('app_enabled');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_params', function (Blueprint $table) {
            $table->dropColumn('wholesaling');
        });
    }
}
