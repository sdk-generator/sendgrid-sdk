<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd\Post\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class AddSubUsersToIpResponse401Errors extends TypedCollection
{
    protected Item $type;
}
