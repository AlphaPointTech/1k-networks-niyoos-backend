<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Store;
use App\Models\SyncError;
use App\Models\Inventory;
use App\Models\PosUser;
use App\Models\Product;
use App\Services\FluidOrder\OrderService;
use Illuminate\Support\Facades\DB;

class ResolveSyncError extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resolve:sync-error {--store=} {--ref_id=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resolve sync errors';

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
        $refIDs = $this->option('ref_id');
        $storeId = $this->option('store');

        $syncErrorQuery = SyncError::where('is_resolved', 0);
        if (!empty($refIDs)) {
          $syncErrorQuery->whereIn('ref_id', $refIDs);
        }

        if (!empty($storeId)){
          $syncErrorQuery->where('store_id', $storeId);
        }

        $syncErrors = $syncErrorQuery->get();

        if (!empty($syncErrors)) {
            $service = new OrderService();
            foreach ($syncErrors as $syncError) {
                var_dump('Processing '.$syncError->ref_id);

                try {
                    $order = json_decode($syncError->json, true);
                    if(preg_match("/orders_invoice_number_unique/", $syncError->error)){
                        $order['invoice_number'] = $order['invoice_number'].'-CNFL';
                    }

                    if(preg_match("/No Inventory lot present/", $syncError->error)) {
                        $isValid = $this->processInventoryError($syncError->error, $syncError->store_id);
                        if(!$isValid) continue;
                    }
                    $store = Store::find($order['store_id']);
                    $user = PosUser::isActive()->where('store_id', $store->id)->first();
                    $service->upsert($order, $store, $user);
                    $syncError->is_resolved = 1;
                    $syncError->save();
                }
                catch (\TypeError $error) {
                    $syncError->error = $error->getMessage();
                    $syncError->save();
                   $this->info($error->getMessage());
               }
                catch(\Exception $e) {
                    $syncError->error = $e->getMessage();
                    $syncError->save();
                    $this->info($e->getMessage());
                }

            }
        }
    }

    private function processInventoryError($error, $storeId)
    {
        $productId = (int) filter_var($error, FILTER_SANITIZE_NUMBER_INT);
        $product = Product::find($productId);
        if(empty($product)){
                return false;
        }

        $inventoryRowExists = Inventory::active()->where(['store_id' => $storeId, 'product_id' => $productId])->exists();
        if($inventoryRowExists) {
            return true;
        }

        $data = [
            'product_id' => $productId,
            'store_id' => $storeId,
            'quantity' => 0,
            'batch_number' => date('Y-m-d')."-MANUAL",
            'status' => 1,
            'user_id' => 1
        ];

        $inventory = Inventory::insert($data);
        return true;
    }
}
