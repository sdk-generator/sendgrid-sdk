<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IpsErrorResponse;

use \SendGridSDK\DTOs\IpsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
