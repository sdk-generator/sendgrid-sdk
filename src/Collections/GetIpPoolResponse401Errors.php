<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetIpPoolResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class GetIpPoolResponse401Errors extends TypedCollection
{
    protected GetIpPoolResponse401ErrorsItem $type;
}
