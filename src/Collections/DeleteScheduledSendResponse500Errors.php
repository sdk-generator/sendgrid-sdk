<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Delete\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteScheduledSendResponse500Errors extends TypedCollection
{
    protected Item $type;
}
