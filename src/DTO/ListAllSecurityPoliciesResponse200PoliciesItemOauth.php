<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ListAllSecurityPoliciesResponse200PoliciesItemOauth extends DTO
{
    public string $client_id;

    public Strings $scopes;

    public string $token_url;
}
