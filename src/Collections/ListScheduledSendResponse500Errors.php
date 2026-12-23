<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListScheduledSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListScheduledSendResponse500Errors extends TypedCollection
{
    protected ListScheduledSendResponse500ErrorsItem $type;
}
