<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetScheduledSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetScheduledSendResponse500Errors extends TypedCollection
{
    protected GetScheduledSendResponse500ErrorsItem $type;
}
