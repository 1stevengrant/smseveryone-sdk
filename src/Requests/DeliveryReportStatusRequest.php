<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;

class DeliveryReportStatusRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $campaignId,
        protected readonly ?string $destination = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/DRStatus';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return array_filter([
            'CampaignId' => $this->campaignId,
            'Destination' => $this->destination,
        ]);
    }
}
