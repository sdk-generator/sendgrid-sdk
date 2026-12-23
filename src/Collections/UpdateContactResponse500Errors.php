<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Put\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
