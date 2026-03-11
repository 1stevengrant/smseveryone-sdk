<?php

use Ghijk\SmsEveryoneSdk\Data\RepliesResponse;

it('parses replies', function () {
    $response = RepliesResponse::fromResponse([
        'Count' => 2,
        'Messages' => [
            [
                'Received' => '2020-07-27T10:01:10',
                'Originator' => '61400123456',
                'Recipient' => '61400190444',
                'MessageText' => 'Thanks, yes i will be at the appointment',
                'ReferenceId' => '4499850',
            ],
            [
                'Received' => '2020-07-27T11:35:10',
                'Originator' => '61400987654',
                'Recipient' => '61400190555',
                'MessageText' => 'Can we reschedule?',
                'ReferenceId' => '4499851',
            ],
        ],
    ]);

    expect($response)
        ->count->toBe(2)
        ->isEmpty()->toBeFalse()
        ->messages->toHaveCount(2);

    expect($response->messages[0])
        ->received->toBe('2020-07-27T10:01:10')
        ->originator->toBe('61400123456')
        ->recipient->toBe('61400190444')
        ->messageText->toBe('Thanks, yes i will be at the appointment')
        ->referenceId->toBe('4499850');
});

it('parses empty replies', function () {
    $response = RepliesResponse::fromResponse([
        'Count' => 0,
        'Messages' => [],
    ]);

    expect($response)
        ->count->toBe(0)
        ->isEmpty()->toBeTrue()
        ->messages->toBeEmpty();
});
