<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;

class GetRepliesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly bool $test = false,
        protected readonly ?int $days = null,
        protected readonly ?string $dateStart = null,
        protected readonly ?string $dateEnd = null,
        protected readonly ?string $originator = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/replies';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return array_filter([
            'Test' => $this->test ?: null,
            'Days' => $this->days,
            'DateStart' => $this->dateStart,
            'DateEnd' => $this->dateEnd,
            'Originator' => $this->originator,
        ]);
    }
}
