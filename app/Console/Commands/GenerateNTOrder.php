<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Store;
use App\Models\PurchaseOrder;
use App\Helpers\Niyotail\Client as NiyotailClient;
use App\Services\PurchaseOrder\PurchaseOrderService;

class GenerateNTOrder extends Command
{
    private $purchaseOrder = null;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:nt_order {store_id?*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates order for auto replenishment';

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
        ini_set('max_execution_time', 600);
        $storeIDs = $this->argument('store_id');
        $storeQuery = Store::active();
        if (!empty($storeIDs)) {
          $storeQuery = $storeQuery->whereIn('id', $storeIDs);
        } else {
          $dayOfWeek = Carbon::now('Asia/Kolkata')->format('l');
          $storeQuery = $storeQuery->whereHas('autoReplenishSchedule', function($query) use($dayOfWeek) {
                            $query->where('day', $dayOfWeek)->where('status', 1);
                        });
        }

        $stores = $storeQuery->get();

        foreach($stores as $store) {
            $this->purchaseOrder = null;

            // sum(IF(quantity) as stock
            $products = DB::select(DB::raw("select gs.store_id, gs.shelf_quantity, gs.reorder_level, gs.reorder_quantity, gs.group_id,
                                            SUM(IFNULL(quantity, 0)) as stock
                                            from group_store gs
                                            left join products p on p.group_id=gs.group_id
                                            left join inventories i on i.store_id=gs.store_id and gs.status=1
                                            and i.status=1 and i.product_id = p.id
                                            left join product_store ps on gs.store_id=ps.store_id and p.id=ps.product_id and ps.status = 1
                                            where gs.reorder_level is not null and gs.store_id = $store->id
                                            group by gs.group_id
                                            having stock <= reorder_level
                                            order by gs.group_id"));
            // $products = DB::select(DB::raw("select gs.store_id, gs.shelf_quantity, gs.reorder_level, gs.reorder_quantity, gs.group_id,
            //                           SUM(CASE WHEN quantity > 0 THEN quantity ELSE 0 END) as stock
            //                           from inventories i
            //                           join group_store gs on i.store_id=gs.store_id and gs.status=1 and gs.store_id = $store->id
            //                           join products p on i.product_id=p.id and p.group_id=gs.group_id
            //                           left join product_store ps on gs.store_id=ps.store_id and p.id=ps.product_id and ps.status = 1 and ps.store_id = $store->id
            //                           where gs.reorder_level is not null and i.status=1 and i.store_id = $store->id
            //                           group by gs.group_id having stock <= reorder_level"));

            $i = 0;
            $params = null;
            $cartProducts = null;
            foreach ($products as $product) {
                $params["product[$i][group_id]"] = $product->group_id;
                $params["product[$i][quantity]"] = ($product->stock > 0) ? max($product->shelf_quantity - $product->stock, $product->reorder_quantity) : $product->shelf_quantity;
                // $cartProducts[$i]['product_id'] = $product->id;
                $cartProducts[$i]['group_id'] = $params["product[$i][group_id]"];
                $cartProducts[$i]['requested_quantity'] = $params["product[$i][quantity]"];
                $cartProducts[$i]['stock'] = $product->stock;
                $i++;
                if ($i == 100) {
                    $this->sendCartRequest($cartProducts, $params, $store);
                    $i = 0;
                    $params = null;
                    $cartProducts = null;
                    sleep(30);
                    $this->sendOrderRequest($store);
                }
            }

            if (!empty($params)) {
              $this->sendCartRequest($cartProducts, $params, $store);
              sleep(30);
              $this->sendOrderRequest($store);
            }
            // $this->sendOrderRequest($store);
        }
    }

    private function sendCartRequest($cartProducts, $params, $store)
    {
        $params['store_id'] = $store->branding;

        $payload['store_id'] = $store->id;
        $payload['products'] = $cartProducts;
        $purchaseOrderService = new PurchaseOrderService();
        $this->purchaseOrder = $purchaseOrderService->create($payload, $this->purchaseOrder);

        $syncClient = App::make(NiyotailClient::class);
        $response = $syncClient->dispatch("v1/cart", 'POST', $params);
        $data = $response->getBody();
        if (!empty($data)) {
            $purchaseOrderService->updateNTCartInfo($this->purchaseOrder, $data['data']);
        }
    }

    private function sendOrderRequest($store)
    {
        $params['store_id'] = $store->branding;
        $params['payment_method'] = 'cash';
        $syncClient = App::make(NiyotailClient::class);
        $response = $syncClient->dispatch("v1/order", 'POST', $params);
        $data = $response->getBody();
        if (!empty($data)) {
            $purchaseOrderService = new PurchaseOrderService();
            $purchaseOrderService->updateNTOrderInfo($this->purchaseOrder, $data['data']);
        }
    }
}
