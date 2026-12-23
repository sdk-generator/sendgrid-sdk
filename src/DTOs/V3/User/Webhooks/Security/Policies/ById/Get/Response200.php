<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200\Policy;

final class Response200 extends DTO
{
    public Policy $policy;
}
