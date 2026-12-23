<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateScheduledSendResponse500Errors extends TypedCollection
{
    protected Item $type;
}
