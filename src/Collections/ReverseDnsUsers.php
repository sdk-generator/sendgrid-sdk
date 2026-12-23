<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ReverseDns\Users\Item;
use \TypedArray\TypedCollection;

final class ReverseDnsUsers extends TypedCollection
{
    protected Item $type;
}
