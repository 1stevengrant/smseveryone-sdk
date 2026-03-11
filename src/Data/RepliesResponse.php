<?php

namespace Ghijk\SmsEveryoneSdk\Data;

final readonly class RepliesResponse
{
    /**
     * @param  array<int, Reply>  $messages
     */
    public function __construct(
        public int $count,
        public array $messages,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromResponse(array $data): self
    {
        return new self(
            count: (int) ($data['Count'] ?? 0),
            messages: array_map(
                fn (array $item) => Reply::fromArray($item),
                $data['Messages'] ?? [],
            ),
        );
    }

    public function isEmpty(): bool
    {
        return $this->count === 0;
    }
}
