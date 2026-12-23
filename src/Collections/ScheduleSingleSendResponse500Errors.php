<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Put\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ScheduleSingleSendResponse500Errors extends TypedCollection
{
    protected Item $type;
}
