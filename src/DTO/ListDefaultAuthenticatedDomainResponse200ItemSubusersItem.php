<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListDefaultAuthenticatedDomainResponse200ItemSubusersItem extends DTO
{
    public int $user_id;

    public string $username;
}
