<?php

namespace Ghijk\SmsEveryoneSdk\Facades;

use Illuminate\Support\Facades\Facade;
use Ghijk\SmsEveryoneSdk\Data\CrmResponse;
use Ghijk\SmsEveryoneSdk\Data\UserSettings;
use Ghijk\SmsEveryoneSdk\Data\OptOutResponse;
use Ghijk\SmsEveryoneSdk\Data\CreditsResponse;
use Ghijk\SmsEveryoneSdk\Data\RepliesResponse;
use Ghijk\SmsEveryoneSdk\Enums\CampaignAction;
use Ghijk\SmsEveryoneSdk\SmsEveryoneConnector;
use Ghijk\SmsEveryoneSdk\Data\CampaignResponse;
use Ghijk\SmsEveryoneSdk\Data\DeliveryReportResponse;
use Ghijk\SmsEveryoneSdk\SmsEveryone as SmsEveryoneManager;

/**
 * @method static CampaignResponse sendSms(string $message, array $destinations, ?string $originator = null)
 * @method static CampaignResponse scheduleSms(string $message, array $destinations, string $timeScheduled, ?string $originator = null, ?string $reference = null)
 * @method static CampaignResponse sendToList(string $message, array $crmIds, ?string $originator = null, ?string $timeScheduled = null, ?string $reference = null)
 * @method static CampaignResponse campaign(CampaignAction $action, string $message = '', array $destinations = [], ?string $originator = null, ?string $timeScheduled = null, ?string $reference = null, array $crmIds = [], ?string $campaignId = null)
 * @method static CampaignResponse modifyCampaign(string $campaignId, ?string $message = null, ?string $originator = null, ?string $timeScheduled = null)
 * @method static CampaignResponse deleteCampaign(string $campaignId)
 * @method static CampaignResponse campaignStatus(string $campaignId)
 * @method static CampaignResponse pauseCampaign(string $campaignId)
 * @method static CampaignResponse unpauseCampaign(string $campaignId)
 * @method static DeliveryReportResponse deliveryStatus(string $campaignId, ?string $destination = null)
 * @method static RepliesResponse replies(bool $test = false, ?int $days = null, ?string $dateStart = null, ?string $dateEnd = null, ?string $originator = null)
 * @method static UserSettings userSettings()
 * @method static OptOutResponse addOptOuts(array $numbers)
 * @method static OptOutResponse deleteOptOuts(array $numbers)
 * @method static OptOutResponse listOptOuts()
 * @method static CrmResponse listCrmGroups(bool $showDeleted = false)
 * @method static CrmResponse crmDetails(int $crmId)
 * @method static CrmResponse createCrmList(string $description, array $numbers = [])
 * @method static CrmResponse appendToCrmList(int $crmId, array $numbers)
 * @method static CrmResponse removeFromCrmList(int $crmId, array $numbers)
 * @method static CrmResponse deleteCrmList(int $crmId)
 * @method static int credits()
 * @method static CreditsResponse addCredits(int $credits)
 * @method static string formatMsisdn(string $number)
 * @method static SmsEveryoneConnector connector()
 *
 * @see SmsEveryoneManager
 */
class SmsEveryone extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SmsEveryoneManager::class;
    }
}
