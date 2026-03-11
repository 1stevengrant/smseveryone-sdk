<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class OptOut
{
    public function __construct(
        public string $added,
        public string $originator,
        public string $messageText,
        public string $reason,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            added: $data['Added'] ?? '',
            originator: $data['Originator'] ?? '',
            messageText: $data['MessageText'] ?? '',
            reason: $data['Reason'] ?? '',
        );
    }
}
