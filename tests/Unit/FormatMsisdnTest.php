<?php

use Ghijk\SmsEveryoneSdk\SmsEveryone;

it('converts local Australian numbers to MSISDN', function () {
    expect(SmsEveryone::formatMsisdn('0412345678'))->toBe('61412345678');
});

it('keeps numbers already in MSISDN format', function () {
    expect(SmsEveryone::formatMsisdn('61412345678'))->toBe('61412345678');
});

it('strips non-numeric characters', function () {
    expect(SmsEveryone::formatMsisdn('+61 412 345 678'))->toBe('61412345678');
});

it('strips dashes and parentheses', function () {
    expect(SmsEveryone::formatMsisdn('(04) 1234-5678'))->toBe('61412345678');
});

it('prepends country code to bare numbers', function () {
    expect(SmsEveryone::formatMsisdn('412345678'))->toBe('61412345678');
});
