<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
