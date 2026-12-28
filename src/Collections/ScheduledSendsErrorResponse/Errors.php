<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ScheduledSendsErrorResponse;

use \SendGridSDK\DTOs\ScheduledSendsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
