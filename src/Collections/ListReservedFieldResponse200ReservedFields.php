<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListReservedFieldResponse200ReservedFieldsItem;
use \TypedArray\TypedCollection;

final class ListReservedFieldResponse200ReservedFields extends TypedCollection
{
    protected ListReservedFieldResponse200ReservedFieldsItem $type;
}
