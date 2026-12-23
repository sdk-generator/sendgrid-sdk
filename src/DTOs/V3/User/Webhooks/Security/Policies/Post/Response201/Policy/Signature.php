<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Post\Response201\Policy;

use \SDKRuntime\Models\DTO;

final class Signature extends DTO
{
    public string $public_key;
}
