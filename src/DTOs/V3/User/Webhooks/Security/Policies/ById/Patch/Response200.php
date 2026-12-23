<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch\Response200\Policy;

final class Response200 extends DTO
{
    public Policy $policy;
}
