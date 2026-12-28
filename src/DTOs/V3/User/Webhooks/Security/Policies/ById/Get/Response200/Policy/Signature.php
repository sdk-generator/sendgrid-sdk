<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200\Policy;

use \SDKRuntime\Models\DTO;

final class Signature extends DTO
{
    public string $public_key;
}
