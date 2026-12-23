<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Status\Get\Response200\Status\Item;
use \TypedArray\TypedCollection;

final class ListStatusResponse200Status extends TypedCollection
{
    protected Item $type;
}
