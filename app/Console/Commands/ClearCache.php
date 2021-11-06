<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\Store;

class ClearCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clear:app-cache {page}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear for a particular page';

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
        $page = $this->argument('page');
        $this->info('Clearing '.$page.'...');
        if ($page == 'app-home') {
            $stores = Store::active()->where('is_visible_consumer')->get();
            foreach ($stores as $store) {
                Cache::forget('app_components_home_'.$store->id);
                Cache::forget('app_top_selling_home_'.$store->id);
                Cache::forget('app_discounts_home_'.$store->id);
                Cache::forget('app_components_offers_'.$store->id);

                Cache::forget('app_components_en_home_'.$store->id);
                Cache::forget('app_components_en_offers_'.$store->id);
                Cache::forget('app_components_hi_home_'.$store->id);
                Cache::forget('app_components_hi_offers_'.$store->id);
            }
        }
    }
}
