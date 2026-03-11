<?php

use Ghijk\SmsEveryoneSdk\Enums\OptOutAction;
use Ghijk\SmsEveryoneSdk\Requests\OptOutsRequest;

it('resolves to the optouts endpoint', function () {
    $request = new OptOutsRequest(action: OptOutAction::List);

    expect($request->resolveEndpoint())->toBe('/optouts');
});

it('builds body for add action', function () {
    $request = new OptOutsRequest(
        action: OptOutAction::Add,
        originators: ['61400123456', '61400222333'],
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'add')
        ->toHaveKey('Originator', ['61400123456', '61400222333']);
});

it('builds body for delete action', function () {
    $request = new OptOutsRequest(
        action: OptOutAction::Delete,
        originators: ['61400123456'],
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'delete')
        ->toHaveKey('Originator', ['61400123456']);
});

it('builds body for list action without originators', function () {
    $request = new OptOutsRequest(action: OptOutAction::List);
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'list')
        ->not->toHaveKey('Originator');
});
