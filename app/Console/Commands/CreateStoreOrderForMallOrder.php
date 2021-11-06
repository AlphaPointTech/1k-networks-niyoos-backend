<?php

namespace App\Console\Commands;

use App\Helpers\Niyotail\Client as NiyotailClient;
use App\Models\Group;
use App\Models\Order;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class CreateStoreOrderForMallOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = '1kmall:create_store_order';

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
     * @return int
     */
    public function handle()
    {
        //convert all pending payment orders to hold
        $this->call('convert:mall-pending-payment-orders');
        $date = Carbon::yesterday();
        $hasNewMallOrders = Order::NewMallOrdersByDate($date)->count() > 0;
        if(!$hasNewMallOrders) return false;

        $mallOrders = Order::with('items')->NewMallOrdersByDate($date)->get();

        $storeIds = $mallOrders->unique('store_id')->pluck('store_id');
        $stores = Store::storeIds($storeIds)->get();

        $storeWiseMallOrders = $mallOrders->groupBy('store_id');

        foreach ($storeWiseMallOrders as $store=>$orders) {
            $store = $stores->where('id', $store)->first();

            $i = 0;
            $params = null;
            $cartProducts = null;

            foreach ($orders as $order) {
                $items = $order->items;
                foreach ($items as $item) {
                    $product = $item->product;
                    $vendor = $product->vendors->where('pivot.vendor_id', '1')->first();
                    $pId = $vendor->pivot->vendor_product_identifier;

                    $groupId = $product->group_id;
                    if(!$groupId) {
                        $group = Group::where('name', 'LIKE', $product->name)->first();
                        if($group) {
                            $groupId = $group->id;
                            $product->group_id = $groupId;
                            $product->save();
                        }
                    }

                    if($groupId) {
                        $params["product[$i][group_id]"] = $item->product->group_id;
                        $params["product[$i][product_id]"] = $pId;
                        $params["product[$i][quantity]"] = $item->quantity;

                        $cartProducts[$i]['group_id'] = $params["product[$i][group_id]"];
                        $cartProducts[$i]['product_id'] = $params["product[$i][product_id]"];
                        $cartProducts[$i]['requested_quantity'] = $params["product[$i][quantity]"];
                        $i++;
                    }
                }
            }

            if (!empty($params)) {
                $params['1kmall_order'] = true;
                $this->sendCartRequest($params, $store);
                sleep(10);
                $this->sendOrderRequest($store, true);
            }
        }

        $this->info('1');
        return 0;
    }

    private function sendCartRequest($params, $store)
    {
        $params['store_id'] = $store->branding;

        $syncClient = App::make(NiyotailClient::class);
        $response = $syncClient->dispatch("v1/cart", 'POST', $params);
        return $response->getBody();
    }

    private function sendOrderRequest($store, $mallOrder = false)
    {
        $params['1kmall_order'] = $mallOrder;
        $params['store_id'] = $store->branding;
        $params['payment_method'] = 'cash';
        $syncClient = App::make(NiyotailClient::class);
        $response = $syncClient->dispatch("v1/order", 'POST', $params);
        return $response->getBody();
    }
}
