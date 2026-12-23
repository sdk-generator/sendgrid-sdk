<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListAllSecurityPoliciesResponse200PoliciesItem extends DTO
{
    public string $id;

    public string $name;

    public ListAllSecurityPoliciesResponse200PoliciesItemOauth $oauth;

    public ListAllSecurityPoliciesResponse200PoliciesItemSignature $signature;
}
