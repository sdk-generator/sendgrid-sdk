<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McContactsErrorResponse;

use \SendGridSDK\DTOs\McContactsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
