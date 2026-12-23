<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class AddIpToAllowListResponse500Errors extends TypedCollection
{
    protected Item $type;
}
