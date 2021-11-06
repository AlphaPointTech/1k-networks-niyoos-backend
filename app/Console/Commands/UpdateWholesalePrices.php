<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateWholesalePrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:wholesaling';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to update wholesale prices & moq';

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
            DB::statement('update pos.products p left join niyoweb.pos_mrp_price pmp on pmp.pos_id = p.id set p.wholesale_price = pmp.ws_sp, p.wholesale_moq = pmp.ws_min_oq where (p.wholesale_price != pmp.ws_sp or pmp.ws_min_oq != p.wholesale_moq) and p.id >= 1');
            DB::statement('update pos.product_store ps left join pos.products p on p.id = ps.product_id  set ps.wholesale_price = p.wholesale_price, ps.wholesale_moq = p.wholesale_moq where (ps.wholesale_price != p.wholesale_price or ps.wholesale_moq != p.wholesale_moq) and ps.product_id >= 1;');
        });
    }
}
