<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;

class RetrieveUserSettingsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/RetrieveUserSettings';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return [];
    }
}
