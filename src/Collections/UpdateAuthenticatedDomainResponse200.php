<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch\Response200\Item;
use \TypedArray\TypedCollection;

final class UpdateAuthenticatedDomainResponse200 extends TypedCollection
{
    protected Item $type;
}
