<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Categories\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListCategoryResponse500Errors extends TypedCollection
{
    protected Item $type;
}
