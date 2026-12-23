<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AlertsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class AlertsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
