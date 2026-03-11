<?php

namespace Ghijk\SmsEveryoneSdk;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\HasTimeout;

class SmsEveryoneConnector extends Connector
{
    use HasTimeout;

    protected int $connectTimeout;

    protected int $requestTimeout;

    public function __construct(
        protected readonly string $apiKey,
        protected readonly string $baseUrl = 'https://smseveryone.com/api',
        int $connectTimeout = 10,
        int $requestTimeout = 30,
    ) {
        $this->connectTimeout = $connectTimeout;
        $this->requestTimeout = $requestTimeout;
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /** @return array<string, string> */
    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => "Basic {$this->apiKey}",
        ];
    }
}
