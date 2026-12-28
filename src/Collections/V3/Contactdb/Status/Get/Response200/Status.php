<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Contactdb\Status\Get\Response200;

use \SendGridSDK\DTOs\V3\Contactdb\Status\Get\Response200\Status\Item;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected Item $type;
}
