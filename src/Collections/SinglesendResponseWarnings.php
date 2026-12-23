<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SinglesendResponse\Warnings\Item;
use \TypedArray\TypedCollection;

final class SinglesendResponseWarnings extends TypedCollection
{
    protected Item $type;
}
