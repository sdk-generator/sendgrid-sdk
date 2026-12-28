<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get\Response200\Policies;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get\Response200\Policies\Item\{Oauth, Signature};

final class Item extends DTO
{
    public string $id;

    public string $name;

    public Oauth $oauth;

    public Signature $signature;
}
