<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ListDeleteConflict\Errors\Item;
use \TypedArray\TypedCollection;

final class ListDeleteConflictErrors extends TypedCollection
{
    protected Item $type;
}
