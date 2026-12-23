<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get\Response200\Suppressions\Item;
use \TypedArray\TypedCollection;

final class GetAsmSuppressionResponse200Suppressions extends TypedCollection
{
    protected Item $type;
}
