<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class CreditsResponse
{
    public function __construct(
        public int $code,
        public int $credits,
        public ?string $message = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        return new self(
            code: (int) ($data['Code'] ?? -1),
            credits: (int) ($data['Credits'] ?? 0),
            message: $data['Message'] ?? null,
        );
    }

    public function successful(): bool
    {
        return $this->code === 0;
    }
}
