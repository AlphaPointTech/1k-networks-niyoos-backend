<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ImportNTProductImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:product-img';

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
        // $imgs = file_get_contents(storage_path('temp/product_images.json'));
        // $imgs = json_decode($imgs, true);
        // foreach ($imgs as $img) {
        //     $prod_img[$img['product_id']] = $img['name'];
        // }
        //
        // DB::table('product_vendor')->select(['product_id', 'vendor_product_identifier'])->orderBy('product_id')->each(function ($pv) use ($prod_img) {
        //     if(isset($prod_img[$pv->vendor_product_identifier])) {
        //         DB::table('products')->where('id', $pv->product_id)->update([
        //             'image_url' => $prod_img[$pv->vendor_product_identifier]
        //         ]);
        //     }
        // }, 500);

        $products = DB::select(DB::raw("select p.id, p.image_url, p.name, pv.vendor_product_identifier,
                                  (select name from niyoweb.product_images where product_id=pv.vendor_product_identifier limit 1) as image
                                  from products p join product_vendor pv
                                  where pv.product_id = p.id
                                  group by p.id having (image is not null and (image_url is null or image_url != image))"));

        foreach($products as $product) {
            $url = 'https://admin.niyotail.com/media/'.$product->vendor_product_identifier.'/'.$product->image;
            $fileName = $product->image;
            $filePath = "media/product/" . $product->vendor_product_identifier . "/" . $fileName;
            $contents = file_get_contents($url);
            Storage::disk('public')->put($filePath, $contents);
            $posProduct = Product::find($product->id);
            $posProduct->image_url = $fileName;
            $posProduct->save();
            $this->info('PID: '.$product->id.'  Image: '.$product->image. '  POS_URL:'.$fileName);
        }
    }
}
