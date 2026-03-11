<?php

use Ghijk\SmsEveryoneSdk\Data\CampaignResponse;

it('parses a successful campaign response', function () {
    $response = CampaignResponse::fromResponse([
        'Code' => 0,
        'CampaignId' => 11967222,
        'Messages' => 5,
        'Segments' => 1,
        'Credits' => 5,
    ]);

    expect($response)
        ->code->toBe(0)
        ->campaignId->toBe(11967222)
        ->messages->toBe(5)
        ->segments->toBe(1)
        ->credits->toBe(5)
        ->message->toBeNull()
        ->successful()->toBeTrue()
        ->failed()->toBeFalse();
});

it('parses an error campaign response', function () {
    $response = CampaignResponse::fromResponse([
        'Message' => 'No valid destination number(s) specified',
        'Code' => -111,
    ]);

    expect($response)
        ->code->toBe(-111)
        ->message->toBe('No valid destination number(s) specified')
        ->campaignId->toBeNull()
        ->successful()->toBeFalse()
        ->failed()->toBeTrue();
});

it('parses a status response', function () {
    $response = CampaignResponse::fromResponse([
        'Message' => 'Scheduled',
        'Code' => 0,
    ]);

    expect($response)
        ->code->toBe(0)
        ->message->toBe('Scheduled')
        ->successful()->toBeTrue();
});

it('parses a delete response', function () {
    $response = CampaignResponse::fromResponse([
        'Message' => 'Deleted',
        'Code' => 0,
    ]);

    expect($response)
        ->successful()->toBeTrue()
        ->message->toBe('Deleted');
});
