<?php

use Ghijk\SmsEveryoneSdk\Data\CreditsResponse;

it('parses a successful add credits response', function () {
    $response = CreditsResponse::fromResponse([
        'Credits' => 8488,
        'Code' => 0,
    ]);

    expect($response)
        ->code->toBe(0)
        ->credits->toBe(8488)
        ->message->toBeNull()
        ->successful()->toBeTrue();
});

it('parses not allowed error', function () {
    $response = CreditsResponse::fromResponse([
        'Message' => 'Not allowed to add credits',
        'Code' => -129,
    ]);

    expect($response)
        ->code->toBe(-129)
        ->message->toBe('Not allowed to add credits')
        ->successful()->toBeFalse();
});

it('parses invalid amount error', function () {
    $response = CreditsResponse::fromResponse([
        'Message' => 'Invalid amount of credits to add',
        'Code' => -130,
    ]);

    expect($response)
        ->code->toBe(-130)
        ->successful()->toBeFalse();
});
