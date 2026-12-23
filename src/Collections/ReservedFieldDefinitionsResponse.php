<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ReservedFieldDefinitionsResponse\Item;
use \TypedArray\TypedCollection;

final class ReservedFieldDefinitionsResponse extends TypedCollection
{
    protected Item $type;
}
