<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class SsoTeammatesBaseResponseProps extends DTO
{
    public string $email;

    public string $first_name;

    public bool $is_admin;

    public bool $is_sso;

    public string $last_name;

    public Strings $scopes;
}
