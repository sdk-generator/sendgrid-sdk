<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ReverseDns;

use \SendGridSDK\DTOs\ReverseDns\Users\Item;
use \TypedArray\TypedCollection;

final class Users extends TypedCollection
{
    protected Item $type;
}
