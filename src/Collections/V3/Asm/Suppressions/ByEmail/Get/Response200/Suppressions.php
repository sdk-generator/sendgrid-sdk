<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Asm\Suppressions\ByEmail\Get\Response200;

use \SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get\Response200\Suppressions\Item;
use \TypedArray\TypedCollection;

final class Suppressions extends TypedCollection
{
    protected Item $type;
}
