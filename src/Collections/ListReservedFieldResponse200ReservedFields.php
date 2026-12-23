<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\ReservedFields\Get\Response200\ReservedFields\Item;
use \TypedArray\TypedCollection;

final class ListReservedFieldResponse200ReservedFields extends TypedCollection
{
    protected Item $type;
}
