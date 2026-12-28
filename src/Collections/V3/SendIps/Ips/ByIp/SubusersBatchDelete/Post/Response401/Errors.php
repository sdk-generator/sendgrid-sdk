<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post\Response401;

use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
