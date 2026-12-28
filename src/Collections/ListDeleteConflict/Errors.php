<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ListDeleteConflict;

use \SendGridSDK\DTOs\ListDeleteConflict\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
