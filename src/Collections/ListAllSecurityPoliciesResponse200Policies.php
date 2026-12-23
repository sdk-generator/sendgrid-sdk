<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get\Response200\Policies\Item;
use \TypedArray\TypedCollection;

final class ListAllSecurityPoliciesResponse200Policies extends TypedCollection
{
    protected Item $type;
}
