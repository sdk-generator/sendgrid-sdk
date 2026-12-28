<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\AccessSettings\Whitelist\Post;

use \SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Post\Ips\Item;
use \TypedArray\TypedCollection;

final class Ips extends TypedCollection
{
    protected Item $type;
}
