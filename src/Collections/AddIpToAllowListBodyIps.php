<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Post\Ips\Item;
use \TypedArray\TypedCollection;

final class AddIpToAllowListBodyIps extends TypedCollection
{
    protected Item $type;
}
