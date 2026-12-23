<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\IpAccessManagement2xxResultItem;
use \TypedArray\TypedCollection;

final class IpAccessManagement2xxResult extends TypedCollection
{
    protected IpAccessManagement2xxResultItem $type;
}
