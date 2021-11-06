<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoreLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_leads', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("mobile");
            $table->boolean("existing_store");
            $table->string("store_name")->nullable(true);
            $table->double("store_size")->nullable(true);
            $table->string("store_address")->nullable(true);
            $table->string("home_address")->nullable(true);
            $table->string("location");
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
        Schema::dropIfExists('store_leads');
    }
}
