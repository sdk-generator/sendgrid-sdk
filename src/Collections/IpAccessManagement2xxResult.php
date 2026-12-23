<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IpAccessManagement2xx\Result\Item;
use \TypedArray\TypedCollection;

final class IpAccessManagement2xxResult extends TypedCollection
{
    protected Item $type;
}
