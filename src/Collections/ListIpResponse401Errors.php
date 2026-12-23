<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListIpResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListIpResponse401Errors extends TypedCollection
{
    protected ListIpResponse401ErrorsItem $type;
}
