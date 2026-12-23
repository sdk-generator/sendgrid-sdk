<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ResendTeammateInviteResponse200 extends DTO
{
    public string $email;

    public bool $is_admin;

    public Strings $scopes;

    public string $token;
}
