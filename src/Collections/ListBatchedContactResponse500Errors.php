<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Batch\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListBatchedContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
