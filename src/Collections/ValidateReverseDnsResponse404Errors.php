<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class ValidateReverseDnsResponse404Errors extends TypedCollection
{
    protected Item $type;
}
