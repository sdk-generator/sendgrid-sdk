<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSecurityPolicyBody extends DTO
{
    public string $name;

    public UpdateSecurityPolicyBodyOauth $oauth;

    public UpdateSecurityPolicyBodySignature $signature;
}
