<?php

use Ghijk\SmsEveryoneSdk\SmsEveryoneConnector;

it('resolves the base url', function () {
    $connector = new SmsEveryoneConnector('test-key');

    expect($connector->resolveBaseUrl())->toBe('https://smseveryone.com/api');
});

it('resolves a custom base url', function () {
    $connector = new SmsEveryoneConnector('test-key', 'https://custom.api/v1');

    expect($connector->resolveBaseUrl())->toBe('https://custom.api/v1');
});

it('includes authorization header', function () {
    $connector = new SmsEveryoneConnector('dGVzdDp0ZXN0');

    $headers = $connector->headers()->all();

    expect($headers)
        ->toHaveKey('Authorization', 'Basic dGVzdDp0ZXN0')
        ->toHaveKey('Content-Type', 'application/json')
        ->toHaveKey('Accept', 'application/json');
});
