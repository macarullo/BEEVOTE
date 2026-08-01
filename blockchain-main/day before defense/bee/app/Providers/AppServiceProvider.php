<?php

namespace App\Providers;

use App\Services\BlockchainService;
use App\Services\SystemLogService;
use App\Services\VoterHashService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(VoterHashService::class, function () {
            return new VoterHashService();
        });

        $this->app->singleton(BlockchainService::class, function ($app) {
            return new BlockchainService(
                $app->make(\App\Services\BeeVoteConsensusManager::class),
                $app->make(\App\Services\PolygonService::class)
            );
        });

        $this->app->singleton(SystemLogService::class, function () {
            return new SystemLogService();
        });
    }

    public function boot(): void
    {
        //
    }
}