<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAllowedIpResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListAllowedIpResponse500Errors extends TypedCollection
{
    protected ListAllowedIpResponse500ErrorsItem $type;
}
