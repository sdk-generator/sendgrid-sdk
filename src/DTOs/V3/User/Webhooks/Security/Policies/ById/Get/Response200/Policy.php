<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Get\Response200\Policy\{Oauth, Signature};

final class Policy extends DTO
{
    public string $id;

    public string $name;

    public Oauth $oauth;

    public Signature $signature;
}
