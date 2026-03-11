<?php

use Ghijk\SmsEveryoneSdk\Enums\DeliveryErrorCode;

it('identifies permanent errors', function () {
    expect(DeliveryErrorCode::InvalidDestinationAddress->isPermanent())->toBeTrue();
    expect(DeliveryErrorCode::NumberNotProvisioned->isPermanent())->toBeTrue();
    expect(DeliveryErrorCode::UnsupportedNumberPlan->isPermanent())->toBeTrue();
});

it('identifies temporary errors', function () {
    expect(DeliveryErrorCode::AbsentSubscriber->isTemporary())->toBeTrue();
    expect(DeliveryErrorCode::HandsetNotSupported->isTemporary())->toBeTrue();
    expect(DeliveryErrorCode::MessageQueueFull->isTemporary())->toBeTrue();
});

it('provides descriptions for all codes', function () {
    foreach (DeliveryErrorCode::cases() as $code) {
        expect($code->description())->toBeString()->not->toBeEmpty();
    }
});

it('can be created from carrier code values', function () {
    expect(DeliveryErrorCode::tryFrom(300))->toBe(DeliveryErrorCode::InvalidDestinationAddress);
    expect(DeliveryErrorCode::tryFrom(152))->toBe(DeliveryErrorCode::NumberNotProvisioned);
    expect(DeliveryErrorCode::tryFrom(9999))->toBeNull();
});
