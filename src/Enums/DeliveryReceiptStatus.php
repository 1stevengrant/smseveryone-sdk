<?php

namespace Ghijk\SmsEveryoneSdk\Enums;

enum DeliveryReceiptStatus: int
{
    case Delivered = 1;
    case Failed = 2;
    case Rejected = 3;
    case Expired = 4;
    case Aborted = 5;
    case Queued = 6;
    case Dispatched = 7;
    case NoDeliveryReceipt = 8;

    public function label(): string
    {
        return match ($this) {
            self::Delivered => 'Delivered',
            self::Failed => 'Failed',
            self::Rejected => 'Rejected',
            self::Expired => 'Expired',
            self::Aborted => 'Aborted',
            self::Queued => 'Queued',
            self::Dispatched => 'Dispatched',
            self::NoDeliveryReceipt => 'No Delivery Receipt',
        };
    }

    public function isTerminal(): bool
    {
        return match ($this) {
            self::Delivered, self::Failed, self::Rejected, self::Expired, self::Aborted, self::NoDeliveryReceipt => true,
            self::Queued, self::Dispatched => false,
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::Delivered;
    }
}
