<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateTeammateResponse400Errors extends TypedCollection
{
    protected Item $type;
}
