<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListAllowedIpResponse500Errors extends TypedCollection
{
    protected Item $type;
}
