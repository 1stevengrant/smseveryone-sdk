<?php

namespace Ghijk\SmsEveryoneSdk\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;
use Ghijk\SmsEveryoneSdk\Enums\CrmAction;

class CrmRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /** @param array<int, string> $numbers */
    public function __construct(
        protected readonly CrmAction $action,
        protected readonly ?int $crmId = null,
        protected readonly ?string $description = null,
        protected readonly array $numbers = [],
        protected readonly bool $showDeleted = false,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/crm';
    }

    /** @return array<string, mixed> */
    protected function defaultBody(): array
    {
        $body = array_filter([
            'Action' => $this->action->value,
            'CrmId' => $this->crmId,
            'Description' => $this->description,
            'Showdeleted' => $this->showDeleted ?: null,
        ]);

        if ($this->numbers !== []) {
            $body['Records'] = [
                ['Number' => implode(',', $this->numbers)],
            ];
        }

        return $body;
    }
}
