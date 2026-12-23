<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListIpAssignedToIpPoolResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListIpAssignedToIpPoolResponse200Result extends TypedCollection
{
    protected ListIpAssignedToIpPoolResponse200ResultItem $type;
}
