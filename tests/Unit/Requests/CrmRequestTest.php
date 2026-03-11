<?php

use Ghijk\SmsEveryoneSdk\Enums\CrmAction;
use Ghijk\SmsEveryoneSdk\Requests\CrmRequest;

it('resolves to the crm endpoint', function () {
    $request = new CrmRequest(action: CrmAction::List);

    expect($request->resolveEndpoint())->toBe('/crm');
});

it('builds body for list action', function () {
    $request = new CrmRequest(action: CrmAction::List);
    $body = $request->body()->all();

    expect($body)->toHaveKey('Action', 'list');
});

it('builds body for details action', function () {
    $request = new CrmRequest(action: CrmAction::Details, crmId: 1234);
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'details')
        ->toHaveKey('CrmId', 1234);
});

it('builds body for create action', function () {
    $request = new CrmRequest(
        action: CrmAction::Create,
        description: 'Daily VIP client SMS',
        numbers: ['61400123456', '61400999111'],
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'create')
        ->toHaveKey('Description', 'Daily VIP client SMS')
        ->toHaveKey('Records');

    expect($body['Records'][0]['Number'])->toBe('61400123456,61400999111');
});

it('builds body for append action', function () {
    $request = new CrmRequest(
        action: CrmAction::Append,
        crmId: 14456,
        numbers: ['61400111555', '61400222333'],
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'append')
        ->toHaveKey('CrmId', 14456)
        ->toHaveKey('Records');
});

it('builds body for delete action', function () {
    $request = new CrmRequest(action: CrmAction::Delete, crmId: 14456);
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'delete')
        ->toHaveKey('CrmId', 14456);
});

it('builds body with showdeleted flag', function () {
    $request = new CrmRequest(action: CrmAction::List, showDeleted: true);
    $body = $request->body()->all();

    expect($body)->toHaveKey('Showdeleted', true);
});
