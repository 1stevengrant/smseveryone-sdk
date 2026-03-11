<?php

use Ghijk\SmsEveryoneSdk\Requests\DeliveryReportStatusRequest;

it('resolves to the DRStatus endpoint', function () {
    $request = new DeliveryReportStatusRequest(campaignId: '11967215');

    expect($request->resolveEndpoint())->toBe('/DRStatus');
});

it('builds body with campaign id only', function () {
    $request = new DeliveryReportStatusRequest(campaignId: '11967215');
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('CampaignId', '11967215')
        ->not->toHaveKey('Destination');
});

it('builds body with campaign id and destination', function () {
    $request = new DeliveryReportStatusRequest(
        campaignId: '11967215',
        destination: '61400123456',
    );
    $body = $request->body()->all();

    expect($body)
        ->toHaveKey('CampaignId', '11967215')
        ->toHaveKey('Destination', '61400123456');
});
