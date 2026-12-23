<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSecurityPolicyResponse200 extends DTO
{
    public GetSecurityPolicyResponse200Policy $policy;
}
