<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McStatsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class McStatsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
