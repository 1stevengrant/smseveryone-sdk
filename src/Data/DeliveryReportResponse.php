<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class DeliveryReportResponse
{
    /**
     * @param  array<int, DeliveryStatus>  $destinations
     */
    public function __construct(
        public string $campaignId,
        public array $destinations,
        public int $count,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        $destinations = array_map(
            fn (array $item) => DeliveryStatus::fromArray($item),
            $data['Destinations'] ?? [],
        );

        return new self(
            campaignId: $data['CampaignID'] ?? $data['CampaignId'] ?? '',
            destinations: $destinations,
            count: (int) ($data['Count'] ?? count($destinations)),
        );
    }
}
