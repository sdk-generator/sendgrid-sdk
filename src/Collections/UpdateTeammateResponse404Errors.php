<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateTeammateResponse404Errors extends TypedCollection
{
    protected Item $type;
}
