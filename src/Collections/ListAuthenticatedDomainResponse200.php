<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListAuthenticatedDomainResponse200 extends TypedCollection
{
    protected Item $type;
}
