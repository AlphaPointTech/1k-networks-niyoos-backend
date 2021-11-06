<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CouponsAddCustomer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->foreignUuid("customer_id")->nullable()->constrained()
                ->onUpdate('cascade')->onDelete('restrict')->after("code");
            $table->dateTime("activates_at")->after("customer_id");
            $table->dateTime("expires_at")->after("activates_at")->nullable();
        });
        DB::statement("update coupons c join rules r on c.rule_id=r.id set activates_at=r.start_at, expires_at=r.end_at");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropColumn("activates_at");
            $table->dropColumn("expires_at");
        });
    }
}
