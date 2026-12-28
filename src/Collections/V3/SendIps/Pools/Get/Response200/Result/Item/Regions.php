<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\SendIps\Pools\Get\Response200\Result\Item;

use \SendGridSDK\Enums\IpAddressManagementItems;
use \TypedArray\TypedCollection;

final class Regions extends TypedCollection
{
    protected IpAddressManagementItems $type;
}
