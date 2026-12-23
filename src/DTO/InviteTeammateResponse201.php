<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\NullableMixeds;

final class InviteTeammateResponse201 extends DTO
{
    public string $email;

    public bool $is_admin;

    public NullableMixeds $scopes;

    public string $token;
}
