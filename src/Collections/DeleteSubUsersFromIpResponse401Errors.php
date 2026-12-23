<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteSubUsersFromIpResponse401Errors extends TypedCollection
{
    protected Item $type;
}
