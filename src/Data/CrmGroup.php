<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class CrmGroup
{
    public function __construct(
        public int $crmId,
        public string $description,
        public int $count,
        public int $parentGroup,
        public int $activeCampaign,
        public string $deleted,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            crmId: (int) ($data['CrmId'] ?? 0),
            description: $data['Description'] ?? '',
            count: (int) ($data['Count'] ?? 0),
            parentGroup: (int) ($data['ParentGroup'] ?? 0),
            activeCampaign: (int) ($data['ActiveCampaign'] ?? 0),
            deleted: $data['Deleted'] ?? '',
        );
    }

    public function isDeleted(): bool
    {
        return $this->deleted !== '';
    }

    public function hasActiveCampaign(): bool
    {
        return $this->activeCampaign > 0;
    }
}
