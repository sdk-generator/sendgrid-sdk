<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSecurityPolicyResponse200PolicySignature extends DTO
{
    public string $public_key;
}
