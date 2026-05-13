<?php

namespace App\Providers;

use App\Services\Contracts\ExportServiceInterface;
use App\Services\Contracts\StatisticsServiceInterface;
use App\Services\ExportService;
use App\Services\StatisticsService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StatisticsServiceInterface::class, StatisticsService::class);
        $this->app->bind(ExportServiceInterface::class, ExportService::class);
    }

    public function boot(): void
    {
        //
    }
}
