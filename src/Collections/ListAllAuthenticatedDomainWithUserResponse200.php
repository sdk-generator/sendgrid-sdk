<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\Subuser\All\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListAllAuthenticatedDomainWithUserResponse200 extends TypedCollection
{
    protected Item $type;
}
