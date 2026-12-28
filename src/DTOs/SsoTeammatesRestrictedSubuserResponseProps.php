<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SsoTeammatesRestrictedSubuserResponseProps\SubuserAccess;

final class SsoTeammatesRestrictedSubuserResponseProps extends DTO
{
    public bool $has_restricted_subuser_access;

    public SubuserAccess $subuser_access;
}
