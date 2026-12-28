<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ScopesErrorResponse;

use \SendGridSDK\DTOs\ScopesErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
