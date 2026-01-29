<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\CashIn;
use App\Models\CashOut;
use App\Models\Order;
use App\Observers\CashInObserver;
use App\Observers\CashOutObserver;
use App\Observers\OrderObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        CashIn::observe(CashInObserver::class);
        CashOut::observe(CashOutObserver::class);
        Order::observe(OrderObserver::class);
    }
}
