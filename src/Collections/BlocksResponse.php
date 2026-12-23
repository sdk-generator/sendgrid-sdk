<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\BlocksResponseItem;
use \TypedArray\TypedCollection;

final class BlocksResponse extends TypedCollection
{
    protected BlocksResponseItem $type;
}
