<?php

namespace Ghijk\SmsEveryoneSdk\Enums;

enum CrmAction: string
{
    case List = 'list';
    case Details = 'details';
    case Create = 'create';
    case Append = 'append';
    case Remove = 'remove';
    case Delete = 'delete';
}
