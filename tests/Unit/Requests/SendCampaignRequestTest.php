<?php

use Saloon\Enums\Method;
use Ghijk\SmsEveryoneSdk\Enums\CampaignAction;
use Ghijk\SmsEveryoneSdk\Requests\SendCampaignRequest;

it('resolves to the campaign endpoint', function () {
    $request = new SendCampaignRequest(action: CampaignAction::Create);

    expect($request->resolveEndpoint())->toBe('/campaign');
});

it('uses POST method', function () {
    $request = new SendCampaignRequest(action: CampaignAction::Create);

    expect($request->getMethod())->toBe(Method::POST);
});

it('builds body for sending to one recipient', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Create,
        message: 'Hello, this is a test',
        originator: '61400190499',
        destinations: ['61400123456'],
    );

    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Message', 'Hello, this is a test')
        ->toHaveKey('Originator', '61400190499')
        ->toHaveKey('Destinations', ['61400123456'])
        ->toHaveKey('Action', 'create');
});

it('builds body for scheduled campaign with reference', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Create,
        message: 'Hello, this is a test',
        originator: '61400190499',
        destinations: ['61400123456', '61400123999'],
        timeScheduled: '202008301300',
        reference: '1234567',
    );

    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('TimeScheduled', '202008301300')
        ->toHaveKey('Reference', '1234567')
        ->toHaveKey('Destinations')
        ->and($body['Destinations'])->toHaveCount(2);
});

it('builds body for sending to CRM list', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Create,
        message: 'Hello, this is a test to a list',
        originator: '61400190499',
        crmIds: [4398],
        timeScheduled: '202307141230',
        reference: '123456',
    );

    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('CrmIds', [4398])
        ->toHaveKey('Action', 'create');
});

it('builds body for delete action', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Delete,
        campaignId: '11967218',
    );

    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('CampaignId', '11967218')
        ->toHaveKey('Action', 'delete');
});

it('builds body for modify action', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Modify,
        message: 'Modified message text',
        originator: '61400111222',
        campaignId: '111626243',
        timeScheduled: '202008301330',
    );

    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('Action', 'modify')
        ->toHaveKey('Message', 'Modified message text')
        ->toHaveKey('CampaignId', '111626243')
        ->toHaveKey('TimeScheduled', '202008301330');
});

it('excludes null fields from body', function () {
    $request = new SendCampaignRequest(
        action: CampaignAction::Create,
        message: 'Test',
        originator: '61400190499',
        destinations: ['61400123456'],
    );

    $body = $request->body()->all();

    expect($body)
        ->not->toHaveKey('TimeScheduled')
        ->not->toHaveKey('Reference')
        ->not->toHaveKey('CampaignId')
        ->not->toHaveKey('CrmIds');
});
