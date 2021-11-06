<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\Niyotail\Client as NiyotailClient;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Group;
use App\Services\ProductService;
use App\Services\BrandService;
use App\Services\GroupService;
use Carbon\Carbon;

class SyncNTProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:nt_products {last_sync_time?*} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to sync products from Niyotail';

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
     //TODO:: Improve syncing code, allow delta sync, store image urls
    public function handle()
    {
        DB::transaction(function () {
            $lasySyncTime = $this->argument('last_sync_time');
            $params = []; //Add last updated at parameter later
            $isForce =  $this->option('force');
            if(!$isForce && empty($lastSyncTime)){
                if(file_exists('storage/sync')) {
                    $lastSyncTime = filemtime('storage/sync');
                    $lastSyncTime = Carbon::createFromTimestamp($lastSyncTime)->toDateTimeString();
                }
            }
            $startTime = microtime(true);
            $syncClient = App::make(NiyotailClient::class);


            try {
                if (!empty($lastSyncTime)) {
                    $params = ['last_sync_time' => $lastSyncTime];
                }
                $params['per_page'] = 500;
                $response = $syncClient->dispatch("v1/sync/products", 'GET', $params);

                $brands = Brand::get();
                $groups = Group::get();
                $brandService = App::make(BrandService::class);
                $productService = App::make(ProductService::class);
                $groupService = App::make(GroupService::class);

                $products = Product::select(DB::raw('products.*, product_vendor.vendor_product_identifier'))
                            ->join('product_vendor', function($join) {
                                $join->on('products.id', '=', 'product_vendor.product_id')
                                ->where('product_vendor.vendor_id', '=', 1);
                            })->get();
                $taxGroups = config('settings.nt_tax_group_mapping');

                do {
                  $syncProducts = $response->getBody();
                  $meta = $syncProducts['meta'];
                  if ($response->getStatusCode() == 200) {
                      foreach ($syncProducts['data'] as $syncProduct) {
                          $request = new Request();
                          //Create brand if doesn't exist
                          $brand = $brands->where('name', $syncProduct['brand']['name'])->first();
                          if (empty($brand)) {
                              $brandRequest = new Request();
                              unset($syncProduct['brand']['id']);
                              $brandRequest->replace($syncProduct['brand']);
                              $brand = $brandService->create($brandRequest);
                              $brands->push($brand);
                          }

                          //Create Group If it doesn't exist
                          if (!empty($syncProduct['group'])) {
                              $group = $groups->where('id', $syncProduct['group']['id'])->first();
                              if (empty($group)) {
                                  $groupRequest = new Request();
                                  unset($syncProduct['group']['brand_id']);
                                  $syncProduct['group']['brand_id'] = $brand->id;
                                  $groupRequest->replace($syncProduct['group']);
                                  $group = $groupService->create($groupRequest);
                                  $groups->push($group);
                              }
                          }
                          //check if product already exist
                          $product = $products->where('vendor_product_identifier', $syncProduct['id'])->first();
                          $syncProduct['vendor_product_identifier'] = $syncProduct['id'];
                          $syncProduct['vendor_id'] = 1;
                          $syncProduct['brand_id'] = $brand->id;
                          $syncProduct['uom'] = getBaseUnitsByCode($syncProduct['uom']);
                          if (!empty($syncProduct['group'])) {
                              $syncProduct['group_id'] = $group->id;
                          }
                          if (!empty($syncProduct['commission_tags'])) {
                              $syncProduct['commission_tags'] = [$syncProduct['commission_tags']];
                          }
                          if (!empty($product)) {
                              $syncProduct['id'] = $product->id;
                              $syncProduct['price'] = $product->price;
                              $syncProduct['status'] = $product->status;
                              $syncProduct['tax_group_id'] = $taxGroups[$syncProduct['tax_group_id']];
                              $request->replace($syncProduct);
                              $posProduct = $productService->updateFromSync($request, $product);
                          }
                          else {
                              unset($syncProduct['id']);
                              $syncProduct['chain_id'] = 1;
                              $syncProduct['price'] = $syncProduct['mrp'];
                              // set default category for new products
                              $syncProduct['category_id'] = 1;
                              $syncProduct['status'] = 1;
                              $syncProduct['tax_group_id'] = $taxGroups[$syncProduct['tax_group_id']];
                              $request->replace($syncProduct);
                              $posProduct = $productService->create($request);
                          }
                      }
                  }
                  $params['page'] = $meta['current_page'] + 1;
                  $response = $syncClient->dispatch("v1/sync/products", 'GET', $params);
                  $this->info("Processing Page ".$params['page']);
              } while($params['page'] <= $meta['last_page']);
              touch('storage/sync');
            } catch (\Exception $exception) {
                $this->info("Exception");
            }
            $endTime = microtime(true);
            var_dump('Start: '.$startTime. '   End:'.$endTime);
        });
    }
}
