<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSecurityPolicyResponse200Policy extends DTO
{
    public string $id;

    public string $name;

    public UpdateSecurityPolicyResponse200PolicyOauth $oauth;
}
