<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Browsers\Stats\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListBrowserStatResponse200 extends TypedCollection
{
    protected Item $type;
}
