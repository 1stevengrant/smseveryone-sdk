<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;

class AddCreditsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly int $credits,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/credits';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return [
            'credits' => $this->credits,
            'action' => 'add',
        ];
    }
}
