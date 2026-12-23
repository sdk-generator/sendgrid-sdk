<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAllSecurityPoliciesResponse200PoliciesItem;
use \TypedArray\TypedCollection;

final class ListAllSecurityPoliciesResponse200Policies extends TypedCollection
{
    protected ListAllSecurityPoliciesResponse200PoliciesItem $type;
}
