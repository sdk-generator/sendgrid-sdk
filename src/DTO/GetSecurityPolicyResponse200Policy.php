<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetSecurityPolicyResponse200Policy extends DTO
{
    public string $id;

    public string $name;

    public GetSecurityPolicyResponse200PolicyOauth $oauth;

    public GetSecurityPolicyResponse200PolicySignature $signature;
}
