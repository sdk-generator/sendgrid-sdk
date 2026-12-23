<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\DefaultModel\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListDefaultAuthenticatedDomainResponse200 extends TypedCollection
{
    protected Item $type;
}
