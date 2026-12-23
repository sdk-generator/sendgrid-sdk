<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{SsoTeammatesBaseRequestPropsSubuserAccess, Strings};
use \SendGridSDK\Enums\Persona;

final class SsoTeammatesBaseRequestProps extends DTO
{
    #[Required]
    public string $first_name;

    public bool $has_restricted_subuser_access;

    public bool $is_admin;

    #[Required]
    public string $last_name;

    public Persona $persona;

    public Strings $scopes;

    public SsoTeammatesBaseRequestPropsSubuserAccess $subuser_access;
}
