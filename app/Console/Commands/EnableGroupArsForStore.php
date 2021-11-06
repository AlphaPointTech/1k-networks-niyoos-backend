<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ProductStore;
use App\Models\GroupStore;

class EnableGroupArsForStore extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enable:group-ars {storeId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to enable all products for store';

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
        $storeId = $this->argument('storeId');

        DB::statement(DB::raw("update product_store set updated_at=updated_at, reorder_level=NULL, reorder_quantity=NULL where store_id=$storeId"));
        DB::statement(DB::raw("update pos.product_store ps join pos.products p on ps.product_id=p.id and ps.store_id=$storeId
                              join pos.group_store gs on gs.store_id=$storeId and gs.group_id=p.group_id
                              set ps.reorder_level=gs.reorder_level, ps.reorder_quantity=gs.reorder_quantity"));
    }
}
