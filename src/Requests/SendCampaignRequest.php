<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;
use Ghijk\SmsEveryoneSdk\Enums\CampaignAction;

class SendCampaignRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, string>  $destinations
     * @param  array<int, int>  $crmIds
     */
    public function __construct(
        protected readonly CampaignAction $action,
        protected readonly string $message = '',
        protected readonly string $originator = '',
        protected readonly array $destinations = [],
        protected readonly ?string $timeScheduled = null,
        protected readonly ?string $reference = null,
        protected readonly array $crmIds = [],
        protected readonly ?string $campaignId = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/campaign';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        return array_filter([
            'Message' => $this->message,
            'Originator' => $this->originator,
            'Destinations' => $this->destinations ?: null,
            'Action' => $this->action->value,
            'TimeScheduled' => $this->timeScheduled,
            'Reference' => $this->reference,
            'CrmIds' => $this->crmIds ?: null,
            'CampaignId' => $this->campaignId,
        ]);
    }
}
