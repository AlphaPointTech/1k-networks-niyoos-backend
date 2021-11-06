<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDevicePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_device_payments', function (Blueprint $table) {
            $table->id();
            $table->string('serial_no');
            $table->decimal('amount');
            $table->string('payment_mode');
            $table->string('txn_id')->unique();
            $table->string('status');
            $table->dateTime('posting_date');
            $table->json('ezetap_response');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_device_payments');
    }
}
