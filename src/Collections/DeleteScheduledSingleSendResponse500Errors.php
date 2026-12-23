<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Delete\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteScheduledSingleSendResponse500Errors extends TypedCollection
{
    protected Item $type;
}
