<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Inventory;
use App\Helpers\Inventory\Actions\InitAction;
use App\Helpers\Inventory\Actions\WriteOff;

use Carbon\Carbon;

class UpdateAuditedInventory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:audited {store}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to update inventory after stock validation';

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
              $storeID = $this->argument('store');
              $auditInventories =  DB::select(DB::raw("select sai.product_id, sum(sai.quantity) as stock,  max(sai.created_at) as last_updated
                                          from pos.stock_audit_items sai, pos.stock_audits sa
                                          where sai.stock_audit_id = sa.id
                                          and sa.store_id = $storeID
                                          and sai.product_id is not null
                                          and sa.ended_at is null
                                          group by sai.product_id"));

              $user = User::where('email', 'bot@1knetworks.com')->first();

              foreach($auditInventories as $auditInventory) {
                  $sale = DB::select(DB::raw("select sum(IFNULL(quantity, 0)) as stock from order_items, orders
                                              where order_items.order_id=orders.id and orders.store_id=$storeID
                                              and product_id=$auditInventory->product_id and (order_items.created_at >= '$auditInventory->last_updated')
                                    "));
		              $sale = empty($sale) || empty($sale[0]) || empty($sale[0]->stock) ? 0 : $sale[0]->stock;
                  $totalActiveInventory = 0;
                  $inventoryToDecrease = 0;
                  $inventories =  Inventory::active()->where('store_id', $storeID)->where('product_id', $auditInventory->product_id)
                                            ->whereRaw("date(created_at) <= '$auditInventory->last_updated'")->get();
                  $totalActiveInventory = $inventories->sum('quantity');

                  if($totalActiveInventory > $auditInventory->stock - $sale) {
                      //Store stock is more than audited so start decreasi$inventoryToDecrease = ng from oldest
                      $inventoryToDecrease = $totalActiveInventory - $auditInventory->stock - $sale;
                      $inventories = $inventories->where('quantity', '>', 0)->sortBy('created_at');
                      foreach($inventories as $inventory) {
                          if ($inventoryToDecrease <= 0) {
                              break;
                          }
                          $this->info('To Decrease: '.$inventoryToDecrease);
                          if ($inventory->quantity >= $inventoryToDecrease) {
                              $this->info('Original: '. $inventory->quantity .' Decreased: '.$inventoryToDecrease.' ID:'.$inventory->id);

                              $remarks = 'Audit write off on '.$auditInventory->last_updated;
                              (new WriteOff($inventory, $inventoryToDecrease, $remarks, $user, NULL))->commit();
                              $inventoryToDecrease = 0;
                          } else {

                              $this->info('Original: '. $inventory->quantity .' Decreasing: '.$inventory->quantity.' ID:'.$inventory->id);
                              $remarks = 'Audit write off on '.$auditInventory->last_updated;
                              $inventoryToDecrease = $inventoryToDecrease - $inventory->quantity;
                              (new WriteOff($inventory, $inventory->quantity, $remarks, $user, NULL))->commit();
                          }
                      }
                  } else if($totalActiveInventory < $auditInventory->stock - $sale) {
                      //Store stock is less than audited so increase from latest
                      $latestInventory = $inventories->sortByDesc('created_at')->first();
                      if (!empty($latestInventory)) {
                          $this->info('Increasing: '.$latestInventory->product_id. ' - '.$auditInventory->stock.' From -'.$latestInventory->quantity);
                          $latestInventory->quantity = $auditInventory->stock;
                          $latestInventory->save();
                      } else {
                          $newInventory = new Inventory();
                          $newInventory->store_id = $storeID;
                          $newInventory->product_id = $auditInventory->product_id;
                          $newInventory->quantity = $auditInventory->stock;
                          $newInventory->batch_number = date('Y-m-d').'-STK-AUDIT-'.$auditInventory->product_id;
                          $newInventory->status = 1;
                          $newInventory->user_id = $user->id;
                          $newInventory->save();
                          (new InitAction($newInventory, $auditInventory->stock))->commit();
                          $this->info('Group To Increase: '.$auditInventory->product_id. ' - '.$auditInventory->stock);
                      }
                  }
              }
        });
    }
}
