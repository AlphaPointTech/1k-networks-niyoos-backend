<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreorderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('preorder_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('preorder_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->decimal('mrp', 8,2);
            $table->decimal('price', 8,2);
            $table->decimal('quantity', 8,3);
            $table->decimal('subtotal', 12,6);
            $table->decimal('tax', 12,6);
            $table->decimal('total', 12,6);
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
        Schema::dropIfExists('preorder_items');
    }
}
