<?php

use Ghijk\SmsEveryoneSdk\Enums\DeliveryErrorCode;
use Ghijk\SmsEveryoneSdk\Data\DeliveryReportResponse;
use Ghijk\SmsEveryoneSdk\Enums\DeliveryReceiptStatus;

it('parses a successful delivery report', function () {
    $response = DeliveryReportResponse::fromResponse([
        'CampaignId' => 11967215,
        'Count' => 1,
        'Destinations' => [
            [
                'Destination' => '61400123456',
                'TimeStamp' => '2020-07-28T11:06:02',
                'Status' => [
                    'DeliveryReceiptStatusId' => 1,
                    'Code' => 0,
                ],
            ],
        ],
    ]);

    expect($response)
        ->campaignId->toBe('11967215')
        ->count->toBe(1)
        ->destinations->toHaveCount(1);

    $status = $response->destinations[0];

    expect($status)
        ->destination->toBe('61400123456')
        ->timestamp->toBe('2020-07-28T11:06:02')
        ->status->toBe(DeliveryReceiptStatus::Delivered)
        ->rawCode->toBe(0)
        ->delivered()->toBeTrue()
        ->failed()->toBeFalse()
        ->pending()->toBeFalse();
});

it('parses a failed delivery report', function () {
    $response = DeliveryReportResponse::fromResponse([
        'CampaignId' => 11967218,
        'Count' => 1,
        'Destinations' => [
            [
                'Destination' => '61400123456',
                'TimeStamp' => '2020-07-28T11:29:16',
                'Status' => [
                    'DeliveryReceiptStatusId' => 2,
                    'Code' => 300,
                ],
            ],
        ],
    ]);

    $status = $response->destinations[0];

    expect($status)
        ->status->toBe(DeliveryReceiptStatus::Failed)
        ->errorCode->toBe(DeliveryErrorCode::InvalidDestinationAddress)
        ->rawCode->toBe(300)
        ->delivered()->toBeFalse()
        ->failed()->toBeTrue();
});

it('parses an empty delivery report', function () {
    $response = DeliveryReportResponse::fromResponse([
        'CampaignId' => 11967210,
        'Count' => 0,
        'Destinations' => [],
    ]);

    expect($response)
        ->count->toBe(0)
        ->destinations->toBeEmpty();
});
