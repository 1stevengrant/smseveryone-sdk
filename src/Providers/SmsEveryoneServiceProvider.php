<?php

namespace Ghijk\SmsEveryoneSdk\Providers;

use Ghijk\SmsEveryoneSdk\SmsEveryone;
use Illuminate\Support\ServiceProvider;
use Ghijk\SmsEveryoneSdk\SmsEveryoneConnector;
use Ghijk\SmsEveryoneSdk\Exceptions\InvalidConfigurationException;

class SmsEveryoneServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/smseveryone.php', 'smseveryone');

        $this->app->singleton(SmsEveryoneConnector::class, function (): SmsEveryoneConnector {
            $apiKey = config('smseveryone.api_key');

            if (empty($apiKey)) {
                throw new InvalidConfigurationException('SMSEveryone API key is not configured. Set SMSEVERYONE_API_KEY in your .env file.');
            }

            return new SmsEveryoneConnector(
                apiKey: $apiKey,
                baseUrl: config('smseveryone.base_url', 'https://smseveryone.com/api'),
                connectTimeout: config('smseveryone.timeout.connect', 10),
                requestTimeout: config('smseveryone.timeout.request', 30),
            );
        });

        $this->app->singleton(SmsEveryone::class, function ($app): SmsEveryone {
            return new SmsEveryone(
                connector: $app->make(SmsEveryoneConnector::class),
                defaultOriginator: config('smseveryone.default_originator', ''),
            );
        });

        $this->app->alias(SmsEveryone::class, 'smseveryone');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/smseveryone.php' => config_path('smseveryone.php'),
            ], 'smseveryone-config');
        }
    }
}
