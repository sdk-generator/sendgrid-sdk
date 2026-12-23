<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Post\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class SearchContactResponse400Errors extends TypedCollection
{
    protected Item $type;
}
