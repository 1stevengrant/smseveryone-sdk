<?php

use Ghijk\SmsEveryoneSdk\Data\UserSettings;

it('parses user settings with unicode enabled', function () {
    $settings = UserSettings::fromResponse([
        'UserId' => 9999,
        'AllowUnicode' => true,
        'AllowInternational' => false,
        'Credits' => 116,
        'Code' => 0,
    ]);

    expect($settings)
        ->userId->toBe(9999)
        ->allowUnicode->toBeTrue()
        ->allowInternational->toBeFalse()
        ->credits->toBe(116)
        ->code->toBe(0)
        ->successful()->toBeTrue();
});

it('parses user settings with international enabled', function () {
    $settings = UserSettings::fromResponse([
        'UserId' => 9998,
        'AllowUnicode' => false,
        'AllowInternational' => true,
        'Credits' => 119,
        'Code' => 0,
    ]);

    expect($settings)
        ->userId->toBe(9998)
        ->allowUnicode->toBeFalse()
        ->allowInternational->toBeTrue()
        ->credits->toBe(119);
});
