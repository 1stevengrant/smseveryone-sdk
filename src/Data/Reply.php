<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class Reply
{
    public function __construct(
        public string $received,
        public string $originator,
        public string $recipient,
        public string $messageText,
        public string $referenceId,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            received: $data['Received'] ?? '',
            originator: $data['Originator'] ?? '',
            recipient: $data['Recipient'] ?? '',
            messageText: $data['MessageText'] ?? '',
            referenceId: $data['ReferenceId'] ?? '',
        );
    }
}
