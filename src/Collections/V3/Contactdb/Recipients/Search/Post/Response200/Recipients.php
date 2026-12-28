<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Contactdb\Recipients\Search\Post\Response200;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post\Response200\Recipients\Item;
use \TypedArray\TypedCollection;

final class Recipients extends TypedCollection
{
    protected Item $type;
}
