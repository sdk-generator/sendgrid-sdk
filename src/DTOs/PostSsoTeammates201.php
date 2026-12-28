<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\PostSsoTeammates201\SubuserAccess;

final class PostSsoTeammates201 extends DTO
{
    public string $email;

    public string $first_name;

    public bool $has_restricted_subuser_access;

    public bool $is_admin;

    public bool $is_sso;

    public string $last_name;

    public Strings $scopes;

    public SubuserAccess $subuser_access;
}
