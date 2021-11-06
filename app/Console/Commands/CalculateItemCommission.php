<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Carbon\Carbon;

class CalculateItemCommission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'calculate:commission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to calculate order commissions based on product category';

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
            // DB::statement('insert into order_item_commission (order_item_id, eligible, commission_tag_id, commission_tag_name, value, commission)
            //               select oi.id as order_item_id, if(date(convert_tz(oi.created_at,"+00:00","+05:30"))>=cts.date_from,1,0) as eligible,
            //               cts.commission_tag_id, ct.name as commission_tag_name,
            //               cts.value, oi.total*cts.value as commission
            //               from pos.order_items oi
            //               left join pos.orders o on o.id = oi.order_id
            //               left join pos.stores s on s.id = o.store_id
            //               left join pos.products p on p.id = oi.product_id
            //               left join pos.commission_tag_product ctp on ctp.product_id = oi.product_id
            //               left join pos.commission_tags ct on ct.id = ctp.commission_tag_id
            //               left join pos.commission_tag_store cts on cts.store_id = s.id and cts.commission_tag_id = ct.id
            //               left join pos.order_item_commission oic on oic.order_item_id = oi.id
            //               where s.name not like ("%zabardast%")
            //               and oic.order_item_id is null and cts.commission_tag_id is not null'
            // );
            DB::statement('call pos.insert_oi_commissions()');
        });
    }
}
