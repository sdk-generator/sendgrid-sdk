<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\SubuserAccess;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\PermissionType;

final class Item extends DTO
{
    public bool $disabled;

    public string $email;

    public int $id;

    public PermissionType $permission_type;

    public Strings $scopes;

    public string $username;
}
