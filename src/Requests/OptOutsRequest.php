<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;
use Ghijk\SmsEveryoneSdk\Enums\OptOutAction;

class OptOutsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /** @param array<int, string> $originators */
    public function __construct(
        protected readonly OptOutAction $action,
        protected readonly array $originators = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/optouts';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return array_filter([
            'Action' => $this->action->value,
            'Originator' => $this->originators ?: null,
        ]);
    }
}
