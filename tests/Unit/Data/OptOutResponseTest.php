<?php

use Ghijk\SmsEveryoneSdk\Data\OptOutResponse;

it('parses add opt-out response', function () {
    $response = OptOutResponse::fromResponse([
        'Message' => 'Origins added',
        'Code' => 0,
    ]);

    expect($response)
        ->code->toBe(0)
        ->message->toBe('Origins added')
        ->successful()->toBeTrue()
        ->optOuts->toBeEmpty();
});

it('parses delete opt-out response', function () {
    $response = OptOutResponse::fromResponse([
        'Message' => 'Deleted 1 OptOut number',
        'Code' => 0,
    ]);

    expect($response)
        ->successful()->toBeTrue()
        ->message->toBe('Deleted 1 OptOut number');
});

it('parses list opt-outs response', function () {
    $response = OptOutResponse::fromResponse([
        'Count' => 2,
        'OptOut' => [
            [
                'Added' => '2018-12-05 18:52:42',
                'Originator' => '61400555555',
                'MessageText' => '',
                'Reason' => 'Client',
            ],
            [
                'Added' => '2016-12-02 15:11:40',
                'Originator' => '61400999999',
                'MessageText' => '',
                'Reason' => 'Client',
            ],
        ],
    ]);

    expect($response)
        ->count->toBe(2)
        ->optOuts->toHaveCount(2);

    expect($response->optOuts[0])
        ->added->toBe('2018-12-05 18:52:42')
        ->originator->toBe('61400555555')
        ->messageText->toBe('')
        ->reason->toBe('Client');
});
