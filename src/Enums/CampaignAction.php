<?php

namespace Ghijk\SmsEveryoneSdk\Enums;

enum CampaignAction: string
{
    case Create = 'create';
    case Modify = 'modify';
    case Delete = 'delete';
    case Status = 'status';
    case Pause = 'pause';
    case Unpause = 'unpause';
}
