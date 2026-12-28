<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\BlocksResponse\Item;
use \TypedArray\TypedCollection;

final class BlocksResponse extends TypedCollection
{
    protected Item $type;
}
