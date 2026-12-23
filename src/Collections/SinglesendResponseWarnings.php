<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SinglesendResponseWarningsItem;
use \TypedArray\TypedCollection;

final class SinglesendResponseWarnings extends TypedCollection
{
    protected SinglesendResponseWarningsItem $type;
}
