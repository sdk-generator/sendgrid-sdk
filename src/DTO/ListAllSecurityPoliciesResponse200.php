<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAllSecurityPoliciesResponse200Policies;

final class ListAllSecurityPoliciesResponse200 extends DTO
{
    public ListAllSecurityPoliciesResponse200Policies $policies;
}
