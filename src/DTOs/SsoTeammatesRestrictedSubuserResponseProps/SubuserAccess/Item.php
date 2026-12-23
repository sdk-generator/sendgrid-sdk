<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SsoTeammatesRestrictedSubuserResponseProps\SubuserAccess;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\PermissionType1;

final class Item extends DTO
{
    public bool $disabled;

    public string $email;

    public int $id;

    public PermissionType1 $permission_type;

    public Strings $scopes;

    public string $username;
}
