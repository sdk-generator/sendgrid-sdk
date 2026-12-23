<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Asm\Suppressions\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListAsmSuppressionResponse200 extends TypedCollection
{
    protected Item $type;
}
