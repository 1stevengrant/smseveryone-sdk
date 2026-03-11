<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class CrmResponse
{
    /**
     * @param  array<int, CrmGroup>  $groups
     * @param  array<int, string>  $records
     */
    public function __construct(
        public int $code,
        public ?string $message = null,
        public ?int $crmId = null,
        public ?string $description = null,
        public int $count = 0,
        public array $groups = [],
        public array $records = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        $groups = array_map(
            fn (array $item) => CrmGroup::fromArray($item),
            $data['Groups'] ?? [],
        );

        $records = array_map(
            fn (array $item) => $item['Number'] ?? '',
            $data['Records'] ?? [],
        );

        return new self(
            code: (int) ($data['Code'] ?? 0),
            message: $data['Message'] ?? null,
            crmId: isset($data['CrmId']) ? (int) $data['CrmId'] : null,
            description: $data['Description'] ?? null,
            count: (int) ($data['Count'] ?? 0),
            groups: $groups,
            records: array_filter($records),
        );
    }

    public function successful(): bool
    {
        return $this->code === 0;
    }
}
