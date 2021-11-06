<?php

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Helpers\Inventory\Actions\InitAction;
use Illuminate\Support\Facades\App;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(!App::environment('production')) {
            $products = Product::active()->get();
            foreach($products as $product){
                $inventory = new Inventory();
                $inventory->product_id = $product->id;
                $inventory->store_id = 1;
                $inventory->quantity = 10;
                $inventory->user_id = 1;
                $inventory->save();

                (new InitAction($inventory, $inventory->quantity))->commit();
            }
        }
    }
}
