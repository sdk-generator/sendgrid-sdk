<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Put\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class ScheduleSingleSendResponse404Errors extends TypedCollection
{
    protected Item $type;
}
