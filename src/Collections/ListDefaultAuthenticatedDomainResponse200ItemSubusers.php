<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\DefaultModel\Get\Response200\Item\Subusers\Item;
use \TypedArray\TypedCollection;

final class ListDefaultAuthenticatedDomainResponse200ItemSubusers extends TypedCollection
{
    protected Item $type;
}
