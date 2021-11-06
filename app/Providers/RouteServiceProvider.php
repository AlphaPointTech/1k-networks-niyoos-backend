<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();

        $this->mapAgentRoutes();
        $this->mapCustomerApiRoutes();
        $this->mapClientRoutes();
        $this->mapWebsiteRoutes();
        $this->mapTicketingRoutes();;
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace.'\Web')
             ->as("web::")
             ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::middleware('api')
             ->namespace($this->namespace.'\Api')
             ->domain(config('app.url_api'))
             ->as("api::")
             ->group(base_path('routes/api.php'));
    }

    protected function mapWebsiteRoutes()
    {
        Route::middleware('api')
             ->namespace($this->namespace.'\Api\Website')
             ->prefix('website')
             ->domain(config('app.url_api'))
             ->as("api.website::")
             ->group(base_path('routes/websiteApi.php'));
    }

    protected function mapAgentRoutes()
    {
        Route::middleware('api')
             ->namespace($this->namespace.'\Api\Agent')
             ->prefix('agent')
             ->domain(config('app.url_api'))
             ->as("api.agent::")
             ->group(base_path('routes/agent.php'));
    }

    protected function mapCustomerApiRoutes()
    {
        Route::middleware('api')
             ->namespace($this->namespace.'\Api\Customer')
             ->prefix('customer')
             ->domain(config('app.url_api'))
             ->as("api.customer::")
             ->group(base_path('routes/customerApi.php'));
    }

    protected function mapClientRoutes()
    {
        Route::middleware('clientApi')
             ->namespace($this->namespace.'\Api\Client')
             ->prefix('client')
             ->domain(config('app.url_api'))
             ->as("api.client::")
             ->group(base_path('routes/clientApi.php'));
    }

    protected function mapTicketingRoutes()
    {
        Route::middleware('api')
             ->namespace($this->namespace.'\Api\Ticket')
             ->prefix('ticket')
             ->domain(config('app.url_api'))
             ->as("api.ticketing::")
             ->group(base_path('routes/ticketing.php'));
    }
}
