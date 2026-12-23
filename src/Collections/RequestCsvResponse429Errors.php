<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Messages\Download\Post\Response429\Errors\Item;
use \TypedArray\TypedCollection;

final class RequestCsvResponse429Errors extends TypedCollection
{
    protected Item $type;
}
