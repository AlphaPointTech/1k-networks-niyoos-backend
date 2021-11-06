<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportProductCategoriesL2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:categoriesl2';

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
        $catmaps = file_get_contents(storage_path('temp/product_category_l2_map.json'));
        $catmaps = json_decode($catmaps, true);

        foreach ($catmaps as $catmap) {
            $map[$catmap['product_id']][] = $catmap['category_l2_id'];
        }

        DB::table('product_vendor')->select(['product_id', 'vendor_product_identifier'])->orderBy('product_id')->each(function ($pv) use ($map) {
            $categories = $map[$pv->vendor_product_identifier];
            foreach ($categories as $category) {
                DB::table('product_category_l2_map')->insert([
                    'product_id' => $pv->product_id,
                    'category_l2_id' => $category,
                ]);
            }
        }, 500);
    }
}
