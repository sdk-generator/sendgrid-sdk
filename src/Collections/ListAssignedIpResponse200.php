<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Assigned\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListAssignedIpResponse200 extends TypedCollection
{
    protected Item $type;
}
