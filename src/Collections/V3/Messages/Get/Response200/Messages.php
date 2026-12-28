<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Messages\Get\Response200;

use \SendGridSDK\DTOs\V3\Messages\Get\Response200\Messages\Item;
use \TypedArray\TypedCollection;

final class Messages extends TypedCollection
{
    protected Item $type;
}
