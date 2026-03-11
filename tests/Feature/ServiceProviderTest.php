<?php

use Ghijk\SmsEveryoneSdk\SmsEveryone;
use Ghijk\SmsEveryoneSdk\SmsEveryoneConnector;
use Ghijk\SmsEveryoneSdk\Exceptions\InvalidConfigurationException;

it('registers the connector as a singleton', function () {
    $connector = app(SmsEveryoneConnector::class);

    expect($connector)->toBeInstanceOf(SmsEveryoneConnector::class);
    expect(app(SmsEveryoneConnector::class))->toBe($connector);
});

it('registers the SmsEveryone client as a singleton', function () {
    $client = app(SmsEveryone::class);

    expect($client)->toBeInstanceOf(SmsEveryone::class);
    expect(app(SmsEveryone::class))->toBe($client);
});

it('resolves via alias', function () {
    $client = app('smseveryone');

    expect($client)->toBeInstanceOf(SmsEveryone::class);
});

it('uses config values for the connector', function () {
    $connector = app(SmsEveryoneConnector::class);

    expect($connector->resolveBaseUrl())->toBe('https://smseveryone.com/api');
    expect($connector->headers()->all())
        ->toHaveKey('Authorization', 'Basic dGVzdDp0ZXN0');
});

it('throws when api key is missing', function () {
    config(['smseveryone.api_key' => '']);

    app()->forgetInstance(SmsEveryoneConnector::class);
    app(SmsEveryoneConnector::class);
})->throws(InvalidConfigurationException::class);

it('publishes config file', function () {
    $this->artisan('vendor:publish', [
        '--tag' => 'smseveryone-config',
    ])->assertSuccessful();
});
