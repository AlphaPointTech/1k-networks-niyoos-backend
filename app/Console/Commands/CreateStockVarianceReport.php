<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory;

class CreateStockVarianceReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:variance {store}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to generate variance report from stock audit';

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
        DB::transaction(function () {
              $storeID = $this->argument('store');
              $auditInventories =  DB::select(
                  DB::raw("select sai.product_id, sum(sai.quantity) as stock,  max(sai.created_at) as last_updated
                  from pos.stock_audit_items sai, pos.stock_audits sa
                  where sai.stock_audit_id = sa.id
                  and sa.store_id = $storeID
                  and sai.product_id is not null
                  and sa.ended_at is null
                  group by sai.product_id")
              );

              echo "Product_Id, Audited Stock, Sales Post Audit, Expected Stock, Actual Stock, Variance\n";

              foreach($auditInventories as $auditInventory) {
                  $sale = DB::select(
                      DB::raw("select sum(IFNULL(quantity, 0)) as stock from order_items, orders
                        where order_items.order_id = orders.id
                        and orders.store_id = $storeID
                        and product_id = $auditInventory->product_id
                        and orders.status = 'fulfilled'
                        and (orders.invoiced_at > '$auditInventory->last_updated')
                        ")
                    );

		          $sale = empty($sale) || empty($sale[0]) || empty($sale[0]->stock) ? 0 : $sale[0]->stock;
                  $totalActiveInventory = 0;
                  $inventoryToDecrease = 0;
                  $inventories =  Inventory::active()->where('store_id', $storeID)
                  ->where('product_id', $auditInventory->product_id)
                  ->whereRaw("date(created_at) <= '$auditInventory->last_updated'")
                  ->get();

                  $totalActiveInventory = $inventories->sum('quantity');
                  $expectedStock = $auditInventory->stock - $sale;
                  $variance = $totalActiveInventory - ($auditInventory->stock - $sale);

                  echo "$auditInventory->product_id, $auditInventory->stock, $sale, $expectedStock, $totalActiveInventory, $variance \n";
              }
          });
    }
}
