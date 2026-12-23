<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListDeviceStatResponse200Item;
use \TypedArray\TypedCollection;

final class ListDeviceStatResponse200 extends TypedCollection
{
    protected ListDeviceStatResponse200Item $type;
}
