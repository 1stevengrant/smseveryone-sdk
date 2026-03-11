<?php

namespace Ghijk\SmsEveryoneSdk\Enums;

enum ApiErrorCode: int
{
    case Success = 0;
    case AccountSuspended = -2;
    case NoCampaignIdOrRef = -100;
    case ModifyDeletedCampaign = -101;
    case ModifyRunningCampaign = -102;
    case ModifyCompletedCampaign = -103;
    case DeletionAfterCutoff = -104;
    case DeleteNonExistent = -105;
    case DeleteCompletedCampaign = -106;
    case DeleteAlreadyDeleted = -107;
    case RescheduledOutage = -108;
    case RescheduledUnknown = -109;
    case StartTimeInPast = -110;
    case NoDestinations = -111;
    case CampaignNotSpecifiedForDelete = -112;
    case OriginatorLengthInvalid = -113;
    case OriginatorInvalidCharacters = -114;
    case ScheduleDateInvalid = -115;
    case MessageTooLong = -116;
    case MessageNotSpecified = -117;
    case CampaignIdNotSpecifiedForStatus = -118;
    case UnicodeNotAllowed = -119;
    case ModifyNonExistent = -120;
    case RemoveFromInvalidCampaign = -121;
    case InvalidAction = -122;
    case StatusNonExistent = -123;
    case ModificationAfterCutoff = -124;
    case NoValidDestinationsOrLists = -125;
    case MalformedJson = -126;
    case CampaignIdNotFound = -127;
    case CrmIdNotFound = -128;
    case NotAllowedToAddCredits = -129;
    case InvalidCreditAmount = -130;
    case OriginatorInvalid = -131;
    case InvalidDateRange = -132;
    case PermanentListCannotDelete = -133;
    case CreditRecordNotFound = -200;
    case CreditsNotSpecified = -201;
    case InsufficientCredits = -202;
    case InsufficientCreditsToComplete = -203;
    case InsufficientBusinessCredits = -204;
    case InsufficientBusinessCreditsToComplete = -205;
    case CreditAccountInactive = -206;
    case CreditRecordAlreadyExists = -207;
    case GatewayOfflineFailover = -500;
    case GatewayOfflineSystemDefault = -501;
    case GatewayOfflineHalted = -502;
    case GatewayOfflineNoFailover = -503;
    case GatewayEndpointUnavailable = -504;
    case GatewayOfflineManual = -505;
    case GatewayOfflineUnknown = -506;

    public function description(): string
    {
        return match ($this) {
            self::Success => 'Message is OK or successful response',
            self::AccountSuspended => 'Account suspended - Contact SMS Everyone',
            self::NoCampaignIdOrRef => 'No CampaignID or ClientRef specified',
            self::ModifyDeletedCampaign => 'Cannot modify a deleted campaign',
            self::ModifyRunningCampaign => 'Cannot modify a running campaign',
            self::ModifyCompletedCampaign => 'Cannot modify a completed campaign',
            self::DeletionAfterCutoff => 'Deletion request after campaign start time cutoff',
            self::DeleteNonExistent => 'Campaign does not exist',
            self::DeleteCompletedCampaign => 'Cannot delete a completed campaign',
            self::DeleteAlreadyDeleted => 'Campaign already deleted',
            self::RescheduledOutage => 'Campaign rescheduled due to outage',
            self::RescheduledUnknown => 'Campaign rescheduled due to unknown reason',
            self::StartTimeInPast => 'Campaign start time has already passed',
            self::NoDestinations => 'No valid destination number(s) specified',
            self::CampaignNotSpecifiedForDelete => 'Campaign not specified for delete action',
            self::OriginatorLengthInvalid => 'Originator length invalid',
            self::OriginatorInvalidCharacters => 'Originator contains invalid characters',
            self::ScheduleDateInvalid => 'Schedule date invalid',
            self::MessageTooLong => 'Message length too long',
            self::MessageNotSpecified => 'Message text not specified',
            self::CampaignIdNotSpecifiedForStatus => 'Campaign ID not specified for status action',
            self::UnicodeNotAllowed => 'Unicode characters not allowed in message text',
            self::ModifyNonExistent => 'Cannot modify non-existent campaign - Check Campaign ID',
            self::RemoveFromInvalidCampaign => 'Cannot remove numbers from invalid campaign',
            self::InvalidAction => 'Invalid action specified',
            self::StatusNonExistent => 'Cannot retrieve status of non-existent campaign',
            self::ModificationAfterCutoff => 'Modification request after campaign start time cutoff',
            self::NoValidDestinationsOrLists => 'No valid Destinations or ListIds found to schedule',
            self::MalformedJson => 'Poorly formed JSON request',
            self::CampaignIdNotFound => 'CampaignId not found',
            self::CrmIdNotFound => 'CrmId not found',
            self::NotAllowedToAddCredits => 'Not allowed to add credits',
            self::InvalidCreditAmount => 'Invalid amount of credits to add',
            self::OriginatorInvalid => 'Originator invalid - Must send from a registered origin',
            self::InvalidDateRange => 'Invalid date range',
            self::PermanentListCannotDelete => 'Cannot delete permanent list',
            self::CreditRecordNotFound => 'Credit record not found',
            self::CreditsNotSpecified => 'Credits to use not specified',
            self::InsufficientCredits => 'Insufficient credits available to start campaign',
            self::InsufficientCreditsToComplete => 'Insufficient credits available to complete campaign',
            self::InsufficientBusinessCredits => 'Insufficient business grade credits to start campaign',
            self::InsufficientBusinessCreditsToComplete => 'Insufficient business grade credits to complete campaign',
            self::CreditAccountInactive => 'Credit account is inactive',
            self::CreditRecordAlreadyExists => 'Credit record already exists',
            self::GatewayOfflineFailover => 'Gateway offline - Using failover gateways',
            self::GatewayOfflineSystemDefault => 'Gateway offline - Using system default gateway',
            self::GatewayOfflineHalted => 'Gateway offline - Campaign processing halted',
            self::GatewayOfflineNoFailover => 'Gateway offline - No failover gateways found',
            self::GatewayEndpointUnavailable => 'Gateway offline - Endpoint unavailable',
            self::GatewayOfflineManual => 'Gateway offline - Manually set',
            self::GatewayOfflineUnknown => 'Gateway offline - Unknown reason',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::Success;
    }

    public function isGatewayError(): bool
    {
        return $this->value <= -500;
    }

    public function isCreditError(): bool
    {
        return $this->value <= -200 && $this->value >= -207;
    }
}
