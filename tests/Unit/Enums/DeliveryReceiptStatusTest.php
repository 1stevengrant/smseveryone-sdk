<?php

use Ghijk\SmsEveryoneSdk\Enums\DeliveryReceiptStatus;

it('has all expected status codes', function () {
    expect(DeliveryReceiptStatus::cases())->toHaveCount(8);
});

it('marks delivered as successful and terminal', function () {
    expect(DeliveryReceiptStatus::Delivered)
        ->isSuccessful()->toBeTrue()
        ->isTerminal()->toBeTrue();
});

it('marks failed as terminal but not successful', function () {
    expect(DeliveryReceiptStatus::Failed)
        ->isSuccessful()->toBeFalse()
        ->isTerminal()->toBeTrue();
});

it('marks queued as non-terminal', function () {
    expect(DeliveryReceiptStatus::Queued)
        ->isTerminal()->toBeFalse()
        ->isSuccessful()->toBeFalse();
});

it('marks dispatched as non-terminal', function () {
    expect(DeliveryReceiptStatus::Dispatched)
        ->isTerminal()->toBeFalse();
});

it('provides labels for all statuses', function () {
    foreach (DeliveryReceiptStatus::cases() as $status) {
        expect($status->label())->toBeString()->not->toBeEmpty();
    }
});
