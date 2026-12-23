<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateScheduledSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateScheduledSendResponse500Errors extends TypedCollection
{
    protected CreateScheduledSendResponse500ErrorsItem $type;
}
