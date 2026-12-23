<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteScheduledSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteScheduledSendResponse500Errors extends TypedCollection
{
    protected DeleteScheduledSendResponse500ErrorsItem $type;
}
