<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ScheduledSendsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class ScheduledSendsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
