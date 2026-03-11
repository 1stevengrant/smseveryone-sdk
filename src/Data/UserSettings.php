<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class UserSettings
{
    public function __construct(
        public int $code,
        public int $userId,
        public int $credits,
        public bool $allowUnicode,
        public bool $allowInternational,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        return new self(
            code: (int) ($data['Code'] ?? -1),
            userId: (int) ($data['UserId'] ?? 0),
            credits: (int) ($data['Credits'] ?? 0),
            allowUnicode: (bool) ($data['AllowUnicode'] ?? false),
            allowInternational: (bool) ($data['AllowInternational'] ?? false),
        );
    }

    public function successful(): bool
    {
        return $this->code === 0;
    }
}
