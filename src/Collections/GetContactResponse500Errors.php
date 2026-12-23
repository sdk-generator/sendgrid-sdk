<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\ById\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
