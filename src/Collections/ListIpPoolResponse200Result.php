<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListIpPoolResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListIpPoolResponse200Result extends TypedCollection
{
    protected ListIpPoolResponse200ResultItem $type;
}
