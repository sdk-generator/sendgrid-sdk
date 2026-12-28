<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McStatsErrorResponse;

use \SendGridSDK\DTOs\McStatsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
