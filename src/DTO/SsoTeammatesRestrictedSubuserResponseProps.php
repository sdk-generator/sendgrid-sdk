<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SsoTeammatesRestrictedSubuserResponsePropsSubuserAccess;

final class SsoTeammatesRestrictedSubuserResponseProps extends DTO
{
    public bool $has_restricted_subuser_access;

    public SsoTeammatesRestrictedSubuserResponsePropsSubuserAccess $subuser_access;
}
