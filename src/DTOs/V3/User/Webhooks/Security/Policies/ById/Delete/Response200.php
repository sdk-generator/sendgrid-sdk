<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Delete;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ?string $policy;
}
