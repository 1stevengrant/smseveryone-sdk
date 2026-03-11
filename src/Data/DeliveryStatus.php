<?php

namespace Ghijk\SmsEveryoneSdk\Data;

use Ghijk\SmsEveryoneSdk\Enums\DeliveryErrorCode;
use Ghijk\SmsEveryoneSdk\Enums\DeliveryReceiptStatus;

final readonly class DeliveryStatus
{
    public function __construct(
        public string $destination,
        public ?string $timestamp = null,
        public ?DeliveryReceiptStatus $status = null,
        public ?DeliveryErrorCode $errorCode = null,
        public ?int $rawCode = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $statusData = $data['Status'] ?? [];

        $rawCode = isset($statusData['Code']) ? (int) $statusData['Code'] : null;

        return new self(
            destination: $data['Destination'] ?? '',
            timestamp: $data['TimeStamp'] ?? null,
            status: isset($statusData['DeliveryReceiptStatusId'])
                ? DeliveryReceiptStatus::tryFrom((int) $statusData['DeliveryReceiptStatusId'])
                : null,
            errorCode: $rawCode !== null ? DeliveryErrorCode::tryFrom($rawCode) : null,
            rawCode: $rawCode,
        );
    }

    public function delivered(): bool
    {
        return $this->status === DeliveryReceiptStatus::Delivered;
    }

    public function failed(): bool
    {
        return $this->status === DeliveryReceiptStatus::Failed;
    }

    public function pending(): bool
    {
        return $this->status !== null && ! $this->status->isTerminal();
    }
}
