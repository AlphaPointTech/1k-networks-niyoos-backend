<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RulesActionsSplit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("insert into actions (rule_id, type, step, quantity, value, product_id, max, priority, stop) select id, offer, source_quantity, target_quantity, value, product_id, max_offer, 0, true from rules;");
        Schema::table('rules', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn('offer');
            $table->dropColumn('value');
            $table->dropColumn('source_quantity');
            $table->dropColumn('target_quantity');
            $table->dropColumn('product_id');
            $table->dropColumn('max_offer');
            $table->unsignedInteger('device_limit')->nullable()->after('user_limit');
        });
        DB::statement("update expressions e join tags t on e.value=t.name set e.value=t.id where e.name='tag';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rules', function (Blueprint $table) {
            //
        });
    }
}
