<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAlertResponse200Item;
use \TypedArray\TypedCollection;

final class ListAlertResponse200 extends TypedCollection
{
    protected ListAlertResponse200Item $type;
}
