<?php

use Ghijk\SmsEveryoneSdk\Requests\AddCreditsRequest;

it('resolves to the credits endpoint', function () {
    $request = new AddCreditsRequest(credits: 1000);

    expect($request->resolveEndpoint())->toBe('/credits');
});

it('builds body with credits and add action', function () {
    $request = new AddCreditsRequest(credits: 1000);
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('credits', 1000)
        ->toHaveKey('action', 'add');
});
