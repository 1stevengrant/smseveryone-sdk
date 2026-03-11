<?php

use Ghijk\SmsEveryoneSdk\Requests\GetRepliesRequest;

it('resolves to the replies endpoint', function () {
    $request = new GetRepliesRequest;

    expect($request->resolveEndpoint())->toBe('/replies');
});

it('builds an empty body for default request', function () {
    $request = new GetRepliesRequest;
    $body = $request->body()->all();

    expect($body)->toBeEmpty();
});

it('builds body with test flag', function () {
    $request = new GetRepliesRequest(test: true);
    $body = $request->body()->all();

    expect($body)->toHaveKey('Test', true);
});

it('builds body with days filter', function () {
    $request = new GetRepliesRequest(days: 2);
    $body = $request->body()->all();

    expect($body)->toHaveKey('Days', 2);
});

it('builds body with date range', function () {
    $request = new GetRepliesRequest(
        dateStart: '2020-06-01',
        dateEnd: '2020-06-30',
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('DateStart', '2020-06-01')
        ->toHaveKey('DateEnd', '2020-06-30');
});

it('builds body with originator filter', function () {
    $request = new GetRepliesRequest(originator: '61400123456');
    $body = $request->body()->all();

    expect($body)->toHaveKey('Originator', '61400123456');
});
