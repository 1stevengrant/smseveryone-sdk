<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class CampaignResponse
{
    public function __construct(
        public int $code,
        public ?int $campaignId = null,
        public ?int $messages = null,
        public ?int $segments = null,
        public ?int $credits = null,
        public ?string $message = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        return new self(
            code: (int) ($data['Code'] ?? -1),
            campaignId: isset($data['CampaignId']) ? (int) $data['CampaignId'] : null,
            messages: isset($data['Messages']) ? (int) $data['Messages'] : null,
            segments: isset($data['Segments']) ? (int) $data['Segments'] : null,
            credits: isset($data['Credits']) ? (int) $data['Credits'] : null,
            message: $data['Message'] ?? null,
        );
    }

    public function successful(): bool
    {
        return $this->code === 0;
    }

    public function failed(): bool
    {
        return $this->code !== 0;
    }
}
