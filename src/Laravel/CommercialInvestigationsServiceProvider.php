<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations\Laravel;

use Illuminate\Support\ServiceProvider;
use NexusCommerce\CommercialInvestigations\CIApiClient;
use NexusCommerce\CommercialInvestigations\CIConfig;
use NexusCommerce\CommercialInvestigations\CommercialInvestigationsService;

class CommercialInvestigationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/commercial-investigations.php',
            'commercial-investigations'
        );

        $this->app->singleton(CIConfig::class, function ($app) {
            return new CIConfig(config('commercial-investigations', []));
        });

        $this->app->singleton(CIApiClient::class, function ($app) {
            $config = $app->make(CIConfig::class);
            return new CIApiClient($config->getBaseUrl());
        });

        $this->app->singleton(CommercialInvestigationsService::class, function ($app) {
            return new CommercialInvestigationsService(
                $app->make(CIConfig::class),
                $app->make(CIApiClient::class)
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/commercial-investigations.php' => config_path('commercial-investigations.php'),
            ], 'commercial-investigations-config');
        }
    }
}
