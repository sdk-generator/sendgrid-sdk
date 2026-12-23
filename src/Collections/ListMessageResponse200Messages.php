<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Messages\Get\Response200\Messages\Item;
use \TypedArray\TypedCollection;

final class ListMessageResponse200Messages extends TypedCollection
{
    protected Item $type;
}
