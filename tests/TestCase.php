<?php

namespace Ghijk\SmsEveryoneSdk\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Ghijk\SmsEveryoneSdk\Providers\SmsEveryoneServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            SmsEveryoneServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('smseveryone.api_key', 'dGVzdDp0ZXN0');
        $app['config']->set('smseveryone.default_originator', '61400190499');
    }
}
