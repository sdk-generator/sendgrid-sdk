<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSecurityPolicyBody extends DTO
{
    public string $name;

    public CreateSecurityPolicyBodyOauth $oauth;

    public CreateSecurityPolicyBodySignature $signature;
}
