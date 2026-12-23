<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSecurityPolicyResponse201Policy extends DTO
{
    public string $id;

    public string $name;

    public CreateSecurityPolicyResponse201PolicyOauth $oauth;

    public CreateSecurityPolicyResponse201PolicySignature $signature;
}
