<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IpAccessManagement2xx;

use \SendGridSDK\DTOs\IpAccessManagement2xx\Result\Item;
use \TypedArray\TypedCollection;

final class Result extends TypedCollection
{
    protected Item $type;
}
