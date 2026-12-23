<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListIpResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListIpResponse200Result extends TypedCollection
{
    protected ListIpResponse200ResultItem $type;
}
