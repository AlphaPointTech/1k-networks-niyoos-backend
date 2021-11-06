<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClientIpToStoreDevicePayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_device_payments', function (Blueprint $table) {
            $table->string('client_ip')->nullable()->after('ezetap_response');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_device_payments', function (Blueprint $table) {
            $table->dropColumn('client_ip');
        });
    }
}
