<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ImportContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
