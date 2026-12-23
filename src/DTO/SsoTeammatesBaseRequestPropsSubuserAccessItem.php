<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\PermissionType;

final class SsoTeammatesBaseRequestPropsSubuserAccessItem extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public PermissionType $permission_type;

    public Strings $scopes;
}
