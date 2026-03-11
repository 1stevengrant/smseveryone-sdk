<?php

use Ghijk\SmsEveryoneSdk\Enums\ApiErrorCode;

it('identifies success', function () {
    expect(ApiErrorCode::Success->isSuccess())->toBeTrue();
    expect(ApiErrorCode::InsufficientCredits->isSuccess())->toBeFalse();
});

it('identifies credit errors', function () {
    expect(ApiErrorCode::InsufficientCredits->isCreditError())->toBeTrue();
    expect(ApiErrorCode::CreditAccountInactive->isCreditError())->toBeTrue();
    expect(ApiErrorCode::NoDestinations->isCreditError())->toBeFalse();
});

it('identifies gateway errors', function () {
    expect(ApiErrorCode::GatewayOfflineFailover->isGatewayError())->toBeTrue();
    expect(ApiErrorCode::GatewayOfflineUnknown->isGatewayError())->toBeTrue();
    expect(ApiErrorCode::InsufficientCredits->isGatewayError())->toBeFalse();
});

it('provides descriptions for all codes', function () {
    foreach (ApiErrorCode::cases() as $code) {
        expect($code->description())->toBeString()->not->toBeEmpty();
    }
});

it('can be created from API response codes', function () {
    expect(ApiErrorCode::tryFrom(-111))->toBe(ApiErrorCode::NoDestinations);
    expect(ApiErrorCode::tryFrom(-202))->toBe(ApiErrorCode::InsufficientCredits);
    expect(ApiErrorCode::tryFrom(0))->toBe(ApiErrorCode::Success);
});
