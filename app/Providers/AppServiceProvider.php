<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // To support indexes created by migrations for mysql < 5.7.7 & mariadb < 10.2.2
        // More details: https://laravel.com/docs/master/migrations#creating-indexes
        Schema::defaultStringLength(191);
        Relation::morphMap([
            'order' => 'App\Models\Order',
            'order_item' => 'App\Models\OrderItem',
            'store' => 'App\Models\Store',
            'brand' => 'App\Models\Brand',
            'category' => 'App\Models\Category',
            'tag' => 'App\Models\Tag',
            'collection' => 'App\Models\Category',
            'product' => 'App\Models\Product',
            'customer' => 'App\Models\Customer',
            'agent' => 'App\Models\Agent',
            'user' => 'App\Models\User',
            'referral' => 'App\Models\Referral',
            'store_incentive' => 'App\Models\StoreIncentive',
            'group' => 'App\Models\Group'
        ]);

        if (!app()->environment('production')) {
            $this->logQueries();
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    private function logQueries()
    {
        DB::listen(function ($query) {
            foreach ($query->bindings as $i => $binding) {
                if ($binding instanceof \DateTime) {
                    $query->bindings[$i] = $binding->format('\'Y-m-d H:i:s\'');
                } else {
                    if (is_string($binding)) {
                        $query->bindings[$i] = "'$binding'";
                    }
                }
            }
            $boundSql = str_replace(['%', '?'], ['%%', '%s'], $query->sql);
            $boundSql = vsprintf($boundSql, $query->bindings);
            $message = "\n" . $boundSql . "\n";
            $message .= 'Time: ' . $query->time . " ms\n\n";
            Log::channel('query')->info($message);
        });
    }
}
