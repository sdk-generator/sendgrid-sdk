<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch\{Oauth, Signature};

final class Patch extends DTO
{
    public string $name;

    public Oauth $oauth;

    public Signature $signature;
}
