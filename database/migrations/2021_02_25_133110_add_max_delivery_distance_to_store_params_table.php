<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMaxDeliveryDistanceToStoreParamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_params', function (Blueprint $table) {
            $table->integer('max_delivery_distance')->after('delivery_enabled')->nullable();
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
            $table->dropColumn('max_delivery_distance');
        });
    }
}
