<?php

namespace Ghijk\SmsEveryoneSdk;

use Ghijk\SmsEveryoneSdk\Enums\CrmAction;
use Ghijk\SmsEveryoneSdk\Data\CrmResponse;
use Ghijk\SmsEveryoneSdk\Data\UserSettings;
use Ghijk\SmsEveryoneSdk\Enums\OptOutAction;
use Ghijk\SmsEveryoneSdk\Data\OptOutResponse;
use Ghijk\SmsEveryoneSdk\Requests\CrmRequest;
use Ghijk\SmsEveryoneSdk\Data\CreditsResponse;
use Ghijk\SmsEveryoneSdk\Data\RepliesResponse;
use Ghijk\SmsEveryoneSdk\Enums\CampaignAction;
use Ghijk\SmsEveryoneSdk\Data\CampaignResponse;
use Ghijk\SmsEveryoneSdk\Requests\OptOutsRequest;
use Ghijk\SmsEveryoneSdk\Requests\AddCreditsRequest;
use Ghijk\SmsEveryoneSdk\Requests\GetRepliesRequest;
use Ghijk\SmsEveryoneSdk\Data\DeliveryReportResponse;
use Ghijk\SmsEveryoneSdk\Requests\SendCampaignRequest;
use Ghijk\SmsEveryoneSdk\Requests\DeliveryReportStatusRequest;
use Ghijk\SmsEveryoneSdk\Requests\RetrieveUserSettingsRequest;

class SmsEveryone
{
    public function __construct(
        protected readonly SmsEveryoneConnector $connector,
        protected readonly string $defaultOriginator = '',
    ) {}

    public function connector(): SmsEveryoneConnector
    {
        return $this->connector;
    }

    /**
     * Send an SMS to one or more recipients.
     *
     * @param  array<int, string>  $destinations  MSISDN format (e.g. 61400123456)
     */
    public function sendSms(
        string $message,
        array $destinations,
        ?string $originator = null,
    ): CampaignResponse {
        return $this->campaign(
            action: CampaignAction::Create,
            message: $message,
            destinations: $destinations,
            originator: $originator,
        );
    }

    /**
     * Schedule an SMS for later delivery.
     *
     * @param  array<int, string>  $destinations  MSISDN format (e.g. 61400123456)
     * @param  string  $timeScheduled  Format: YYYYMMDDHHMM (e.g. 202008301300)
     */
    public function scheduleSms(
        string $message,
        array $destinations,
        string $timeScheduled,
        ?string $originator = null,
        ?string $reference = null,
    ): CampaignResponse {
        return $this->campaign(
            action: CampaignAction::Create,
            message: $message,
            destinations: $destinations,
            originator: $originator,
            timeScheduled: $timeScheduled,
            reference: $reference,
        );
    }

    /**
     * Send an SMS to a stored CRM list.
     *
     * @param  array<int, int>  $crmIds
     */
    public function sendToList(
        string $message,
        array $crmIds,
        ?string $originator = null,
        ?string $timeScheduled = null,
        ?string $reference = null,
    ): CampaignResponse {
        return $this->campaign(
            action: CampaignAction::Create,
            message: $message,
            originator: $originator,
            crmIds: $crmIds,
            timeScheduled: $timeScheduled,
            reference: $reference,
        );
    }

    public function modifyCampaign(
        string $campaignId,
        ?string $message = null,
        ?string $originator = null,
        ?string $timeScheduled = null,
    ): CampaignResponse {
        return $this->campaign(
            action: CampaignAction::Modify,
            message: $message ?? '',
            originator: $originator,
            campaignId: $campaignId,
            timeScheduled: $timeScheduled,
        );
    }

    public function deleteCampaign(string $campaignId): CampaignResponse
    {
        return $this->campaign(
            action: CampaignAction::Delete,
            campaignId: $campaignId,
        );
    }

    public function campaignStatus(string $campaignId): CampaignResponse
    {
        return $this->campaign(
            action: CampaignAction::Status,
            campaignId: $campaignId,
        );
    }

    public function pauseCampaign(string $campaignId): CampaignResponse
    {
        return $this->campaign(
            action: CampaignAction::Pause,
            campaignId: $campaignId,
        );
    }

    public function unpauseCampaign(string $campaignId): CampaignResponse
    {
        return $this->campaign(
            action: CampaignAction::Unpause,
            campaignId: $campaignId,
        );
    }

    /**
     * Full campaign request with all parameters.
     *
     * @param  array<int, string>  $destinations
     * @param  array<int, int>  $crmIds
     */
    public function campaign(
        CampaignAction $action,
        string $message = '',
        array $destinations = [],
        ?string $originator = null,
        ?string $timeScheduled = null,
        ?string $reference = null,
        array $crmIds = [],
        ?string $campaignId = null,
    ): CampaignResponse {
        $response = $this->connector->send(
            new SendCampaignRequest(
                action: $action,
                message: $message,
                originator: $originator ?? $this->defaultOriginator,
                destinations: $destinations,
                timeScheduled: $timeScheduled,
                reference: $reference,
                crmIds: $crmIds,
                campaignId: $campaignId,
            ),
        );

        return CampaignResponse::fromResponse($response->json());
    }

    /**
     * Check delivery status of a campaign or single message.
     *
     * @param  string  $campaignId  The campaign ID
     * @param  string|null  $destination  Optional specific MSISDN to check
     */
    public function deliveryStatus(string $campaignId, ?string $destination = null): DeliveryReportResponse
    {
        $response = $this->connector->send(
            new DeliveryReportStatusRequest(
                campaignId: $campaignId,
                destination: $destination,
            ),
        );

        return DeliveryReportResponse::fromResponse($response->json());
    }

    /**
     * Retrieve new replies since last check.
     * Replies are flagged as 'retrieved' unless test mode or date filters are used.
     */
    public function replies(
        bool $test = false,
        ?int $days = null,
        ?string $dateStart = null,
        ?string $dateEnd = null,
        ?string $originator = null,
    ): RepliesResponse {
        $response = $this->connector->send(
            new GetRepliesRequest(
                test: $test,
                days: $days,
                dateStart: $dateStart,
                dateEnd: $dateEnd,
                originator: $originator,
            ),
        );

        return RepliesResponse::fromResponse($response->json());
    }

    public function userSettings(): UserSettings
    {
        $response = $this->connector->send(
            new RetrieveUserSettingsRequest,
        );

        return UserSettings::fromResponse($response->json());
    }

    /**
     * Add numbers to the opt-out (unsubscribe) database.
     *
     * @param  array<int, string>  $numbers  MSISDN format (e.g. 61400123456)
     */
    public function addOptOuts(array $numbers): OptOutResponse
    {
        $response = $this->connector->send(
            new OptOutsRequest(
                action: OptOutAction::Add,
                originators: $numbers,
            ),
        );

        return OptOutResponse::fromResponse($response->json());
    }

    /**
     * Remove numbers from the opt-out database (resubscribe).
     *
     * @param  array<int, string>  $numbers  MSISDN format (e.g. 61400123456)
     */
    public function deleteOptOuts(array $numbers): OptOutResponse
    {
        $response = $this->connector->send(
            new OptOutsRequest(
                action: OptOutAction::Delete,
                originators: $numbers,
            ),
        );

        return OptOutResponse::fromResponse($response->json());
    }

    /**
     * Retrieve a list of all opted-out numbers.
     */
    public function listOptOuts(): OptOutResponse
    {
        $response = $this->connector->send(
            new OptOutsRequest(action: OptOutAction::List),
        );

        return OptOutResponse::fromResponse($response->json());
    }

    /**
     * Retrieve all CRM lists.
     */
    public function listCrmGroups(bool $showDeleted = false): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(action: CrmAction::List, showDeleted: $showDeleted),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Retrieve the mobile numbers in a specific list.
     */
    public function crmDetails(int $crmId): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(action: CrmAction::Details, crmId: $crmId),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Create a new CRM list.
     *
     * @param  array<int, string>  $numbers  MSISDN format
     */
    public function createCrmList(string $description, array $numbers = []): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(
                action: CrmAction::Create,
                description: $description,
                numbers: $numbers,
            ),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Add numbers to an existing CRM list.
     *
     * @param  array<int, string>  $numbers  MSISDN format
     */
    public function appendToCrmList(int $crmId, array $numbers): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(
                action: CrmAction::Append,
                crmId: $crmId,
                numbers: $numbers,
            ),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Remove numbers from a CRM list.
     *
     * @param  array<int, string>  $numbers  MSISDN format
     */
    public function removeFromCrmList(int $crmId, array $numbers): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(
                action: CrmAction::Remove,
                crmId: $crmId,
                numbers: $numbers,
            ),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Delete a CRM list.
     */
    public function deleteCrmList(int $crmId): CrmResponse
    {
        $response = $this->connector->send(
            new CrmRequest(action: CrmAction::Delete, crmId: $crmId),
        );

        return CrmResponse::fromResponse($response->json());
    }

    /**
     * Quick check of remaining SMS credits.
     */
    public function credits(): int
    {
        return $this->userSettings()->credits;
    }

    /**
     * Add credits to a sub-account (requires pre-approval from SMS Everyone).
     * Auth must use the sub-client's credentials, not the parent account.
     */
    public function addCredits(int $credits): CreditsResponse
    {
        $response = $this->connector->send(
            new AddCreditsRequest(credits: $credits),
        );

        return CreditsResponse::fromResponse($response->json());
    }

    /**
     * Format a phone number to MSISDN format (Australian).
     * Converts 0412345678 to 61412345678.
     */
    public static function formatMsisdn(string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (str_starts_with($number, '0')) {
            $number = '61' . mb_substr($number, 1);
        }

        if (! str_starts_with($number, '61')) {
            $number = '61' . $number;
        }

        return $number;
    }
}
