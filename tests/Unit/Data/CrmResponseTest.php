<?php

use Ghijk\SmsEveryoneSdk\Data\CrmResponse;

it('parses list of CRM groups', function () {
    $response = CrmResponse::fromResponse([
        'Count' => 4,
        'Groups' => [
            [
                'CrmId' => 123,
                'Description' => 'Saturday Night SMS',
                'Count' => 76,
                'ParentGroup' => 0,
                'ActiveCampaign' => 0,
                'Deleted' => '',
            ],
            [
                'CrmId' => 756,
                'Description' => 'VIP list',
                'Count' => 494,
                'ParentGroup' => 0,
                'ActiveCampaign' => 0,
                'Deleted' => '',
            ],
        ],
    ]);

    expect($response)
        ->count->toBe(4)
        ->groups->toHaveCount(2);

    expect($response->groups[0])
        ->crmId->toBe(123)
        ->description->toBe('Saturday Night SMS')
        ->count->toBe(76)
        ->isDeleted()->toBeFalse()
        ->hasActiveCampaign()->toBeFalse();
});

it('parses CRM details with records', function () {
    $response = CrmResponse::fromResponse([
        'CrmId' => 710,
        'Description' => 'Staff List',
        'Count' => 3,
        'Records' => [
            ['Number' => '61400000000'],
            ['Number' => '61400999888'],
            ['Number' => '61423090878'],
        ],
    ]);

    expect($response)
        ->crmId->toBe(710)
        ->description->toBe('Staff List')
        ->count->toBe(3)
        ->records->toHaveCount(3)
        ->records->{0}->toBe('61400000000');
});

it('parses create response', function () {
    $response = CrmResponse::fromResponse([
        'CrmId' => 2496,
        'Message' => 'CRM created',
    ]);

    expect($response)
        ->crmId->toBe(2496)
        ->message->toBe('CRM created');
});

it('parses append response', function () {
    $response = CrmResponse::fromResponse([
        'Message' => 'Added 1 number',
        'Code' => 0,
    ]);

    expect($response)
        ->successful()->toBeTrue()
        ->message->toBe('Added 1 number');
});

it('parses delete response', function () {
    $response = CrmResponse::fromResponse([
        'Message' => 'Deleted',
        'Code' => 0,
    ]);

    expect($response)
        ->successful()->toBeTrue()
        ->message->toBe('Deleted');
});
