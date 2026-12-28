<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\ById\Patch\Response200\Policy;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Oauth extends DTO
{
    public string $client_id;

    public Strings $scopes;

    public string $token_url;
}
