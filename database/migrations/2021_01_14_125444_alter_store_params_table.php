<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStoreParamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_params', function (Blueprint $table) {
            $table->boolean('app_enabled')->default(0)->after('delivery_enabled');
            $table->string('delivery_limit')->nullable()->after('delivery_enabled');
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
            $table->dropColumn('app_enabled');
            $table->dropColumn('delivery_limit');
        });
    }
}
