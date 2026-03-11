<?php

namespace Ghijk\SmsEveryoneSdk\Enums;

enum DeliveryErrorCode: int
{
    case CarrierError = 1;
    case InternalCarrierRouting = 3;
    case CarrierRoutingError = 5;
    case CarrierRoutingError2 = 6;
    case UnsupportedNumberPlan = 9;
    case UnsupportedTypeOfNumber = 10;
    case MessageNotDeliverable = 11;
    case DiallingZoneNotFound = 12;
    case ImsiNotAllowed = 13;
    case HandsetNotSupported = 18;
    case SubscriberUnknownOrBarred = 31;
    case InternalCarrierError = 32;
    case UnknownError40 = 40;
    case InternalCarrierError41 = 41;
    case OriginatorBlocked = 54;
    case DestinationBlocked = 60;
    case KeywordBlocked = 61;
    case ScAddressBlocked = 62;
    case ExceededQuota = 63;
    case LoopDetected = 64;
    case CarrierInternalError65 = 65;
    case CarrierInternalError71 = 71;
    case CarrierInternalError72 = 72;
    case CarrierInternalError74 = 74;
    case CarrierInternalError75 = 75;
    case CarrierSystemFailure = 102;
    case DataMissing = 104;
    case UnknownSubscriber = 150;
    case CallBarredBlacklisted = 151;
    case NumberNotProvisioned = 152;
    case AbsentSubscriber = 153;
    case TemporaryProblem161 = 161;
    case TemporaryProblem162 = 162;
    case UnknownError164 = 164;
    case UnidentifiedSubscriber = 200;
    case SubscriberAbsentPeriod = 201;
    case NoSmsProvision = 204;
    case CarrierSystemFailureNetwork = 207;
    case InsufficientMemory = 210;
    case EquipmentNotSmsEquipped = 212;
    case LostReach = 213;
    case MessageBarred217 = 217;
    case MessageBarred254 = 254;
    case MessageBarred255 = 255;
    case MessageBarred256 = 256;
    case InvalidDestinationAddress = 300;
    case InvalidDestinationNumberPlan = 301;
    case InvalidDestinationType = 302;
    case InvalidSourceAddress = 310;
    case EsmePermanentError = 320;
    case EsmeRejectError = 321;
    case InvalidServiceType = 331;
    case RequestFailed = 349;
    case MessageQueueFull = 360;
    case ExternalError = 361;
    case UnknownError399 = 399;
    case MessageExpired = 406;
    case SmscRejected = 412;
    case OtherError = 5000;

    public function isPermanent(): bool
    {
        return match ($this) {
            self::CarrierError,
            self::InternalCarrierRouting,
            self::CarrierRoutingError,
            self::CarrierRoutingError2,
            self::UnsupportedNumberPlan,
            self::UnsupportedTypeOfNumber,
            self::MessageNotDeliverable,
            self::DiallingZoneNotFound,
            self::ImsiNotAllowed,
            self::OriginatorBlocked,
            self::DestinationBlocked,
            self::KeywordBlocked,
            self::ScAddressBlocked,
            self::ExceededQuota,
            self::LoopDetected,
            self::UnknownSubscriber,
            self::CallBarredBlacklisted,
            self::NumberNotProvisioned,
            self::InvalidDestinationAddress,
            self::InvalidDestinationNumberPlan,
            self::InvalidDestinationType,
            self::InvalidSourceAddress,
            self::EsmePermanentError,
            self::EsmeRejectError,
            self::InvalidServiceType,
            self::SmscRejected,
            self::OtherError => true,
            default => false,
        };
    }

    public function isTemporary(): bool
    {
        return ! $this->isPermanent();
    }

    public function description(): string
    {
        return match ($this) {
            self::CarrierError => 'Carrier Error - Report to SMS Everyone',
            self::InternalCarrierRouting => 'Internal carrier routing error - Report to SMS Everyone',
            self::CarrierRoutingError => 'Carrier routing error - Report to SMS Everyone',
            self::CarrierRoutingError2 => 'Carrier routing error - Report to SMS Everyone',
            self::UnsupportedNumberPlan => 'Unsupported number plan - Check the number',
            self::UnsupportedTypeOfNumber => 'Unsupported type of number',
            self::MessageNotDeliverable => 'Message cannot be delivered / Routing error',
            self::DiallingZoneNotFound => 'Dialling zone not found',
            self::ImsiNotAllowed => 'IMSI not allowed - Check the number',
            self::HandsetNotSupported => 'Handset does not support SMS',
            self::SubscriberUnknownOrBarred => 'Subscriber unknown or barred',
            self::InternalCarrierError => 'Internal carrier error - Report to SMS Everyone',
            self::UnknownError40 => 'Unknown error',
            self::InternalCarrierError41 => 'Internal carrier error - Report to SMS Everyone',
            self::OriginatorBlocked => 'Originator blocked by end user',
            self::DestinationBlocked => 'Destination blocked',
            self::KeywordBlocked => 'Keyword blocked - Check message content',
            self::ScAddressBlocked => 'SC address blocked',
            self::ExceededQuota => 'Blocked due to exceeded quota',
            self::LoopDetected => 'Loop detected',
            self::CarrierInternalError65, self::CarrierInternalError71,
            self::CarrierInternalError72, self::CarrierInternalError74,
            self::CarrierInternalError75 => 'Carrier internal error - Report to SMS Everyone',
            self::CarrierSystemFailure => 'Carrier system failure',
            self::DataMissing => 'Data missing - Check number',
            self::UnknownSubscriber => 'Unknown subscriber - Number not found',
            self::CallBarredBlacklisted => 'Call barred / Blacklisted',
            self::NumberNotProvisioned => 'Number not provisioned, cancelled, or cannot receive SMS',
            self::AbsentSubscriber => 'Absent subscriber',
            self::TemporaryProblem161, self::TemporaryProblem162 => 'Temporary problem or lost reach',
            self::UnknownError164 => 'Unknown error',
            self::UnidentifiedSubscriber => 'Unidentified subscriber',
            self::SubscriberAbsentPeriod => 'Subscriber absent for a period of time',
            self::NoSmsProvision => 'No SMS provision in destination SIM',
            self::CarrierSystemFailureNetwork => 'Carrier system failure - Network or protocol failure',
            self::InsufficientMemory => 'MS does not have enough memory',
            self::EquipmentNotSmsEquipped => 'Equipment not SMS equipped',
            self::LostReach => 'Lost reach to handset - Check the number',
            self::MessageBarred217, self::MessageBarred254,
            self::MessageBarred255, self::MessageBarred256 => 'Message barred',
            self::InvalidDestinationAddress => 'Invalid destination address',
            self::InvalidDestinationNumberPlan => 'Invalid destination numbering plan',
            self::InvalidDestinationType => 'Invalid destination type of number',
            self::InvalidSourceAddress => 'Invalid source address - Check originator',
            self::EsmePermanentError => 'ESME receiver permanent error - Check destination number',
            self::EsmeRejectError => 'ESME receiver reject error - Problem routing SMS',
            self::InvalidServiceType => 'Invalid service type',
            self::RequestFailed => 'Request failed',
            self::MessageQueueFull => 'Message queue full',
            self::ExternalError => 'External error - Report to SMS Everyone',
            self::UnknownError399 => 'Unknown error',
            self::MessageExpired => 'Message expired before reaching SMSC',
            self::SmscRejected => 'SMSC rejected - Account not provisioned for this region',
            self::OtherError => 'Other error',
        };
    }
}
