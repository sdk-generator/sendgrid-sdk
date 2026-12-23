<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetIpResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class GetIpResponse401Errors extends TypedCollection
{
    protected GetIpResponse401ErrorsItem $type;
}
