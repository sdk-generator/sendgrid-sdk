<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateScheduledSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateScheduledSendResponse500Errors extends TypedCollection
{
    protected UpdateScheduledSendResponse500ErrorsItem $type;
}
