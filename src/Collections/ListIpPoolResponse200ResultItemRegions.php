<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\IpAddressManagementItems;
use \TypedArray\TypedCollection;

final class ListIpPoolResponse200ResultItemRegions extends TypedCollection
{
    protected IpAddressManagementItems $type;
}
