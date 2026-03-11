<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class OptOutResponse
{
    /**
     * @param  array<int, OptOut>  $optOuts
     */
    public function __construct(
        public int $code,
        public ?string $message = null,
        public int $count = 0,
        public array $optOuts = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        return new self(
            code: (int) ($data['Code'] ?? -1),
            message: $data['Message'] ?? null,
            count: (int) ($data['Count'] ?? 0),
            optOuts: array_map(
                fn (array $item) => OptOut::fromArray($item),
                $data['OptOut'] ?? [],
            ),
        );
    }

    public function successful(): bool
    {
        return $this->code === 0;
    }
}
