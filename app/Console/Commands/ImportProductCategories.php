<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportProductCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $coll = file_get_contents(storage_path('temp/collections.json'));
        $coll = json_decode($coll, true);
        foreach ($coll as $collection) {
            $collections[$collection['id']] = ['name' => $collection['name'], 'icon' => $collection['icon']];
        }

        $cps = file_get_contents(storage_path('temp/collection_product.json'));
        $cps = json_decode($cps, true);
        foreach ($cps as $cp) {
            $product_collection[$cp['product_id']] = $cp['collection_id'];
        }

        foreach ($collections as $id => $c) {
            DB::table('categories')->updateOrInsert([
                'id' => $id
            ], [
                'name' => $c['name'],
                'icon' => $c['icon']
            ]);
        }

        DB::table('product_vendor')->select(['product_id', 'vendor_product_identifier'])->orderBy('product_id')->each(function ($pv) use ($product_collection) {
            DB::table('products')->where('id', $pv->product_id)->update([
                'category_id' => $product_collection[$pv->vendor_product_identifier]
            ]);
        }, 500);
    }
}
