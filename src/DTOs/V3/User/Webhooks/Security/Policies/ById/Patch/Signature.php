<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch;

use \SDKRuntime\Models\DTO;

final class Signature extends DTO
{
    public bool $enabled;
}
