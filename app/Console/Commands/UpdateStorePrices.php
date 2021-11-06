<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


class UpdateStorePrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:store-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Store Prices';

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
        DB::transaction(function () {
            // DB::statement('call niyoweb.update_pos_consumer_prices("update")');
            DB::statement('update pos.products p left join niyoweb.pos_mrp_price pmp on pmp.pos_id = p.id set p.old_price = p.price, p.price = pmp.new_sp, p.old_mrp = p.mrp, p.mrp = pmp.new_mrp where p.id >= 1');

            DB::statement('update pos.product_store ps left join pos.products p on p.id = ps.product_id  set ps.old_price = ps.price, ps.price = p.price, ps.auto_pricing_at = now() where ps.price != p.price and ps.product_id >= 1;');
        });
    }
}
