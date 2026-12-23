<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class InviteTeammateBody extends DTO
{
    #[Required, Pattern('^.*@.*\\..*'), Length(min: 5, max: 255)]
    public string $email;

    #[Required]
    public bool $is_admin;

    #[Required]
    public Strings $scopes;
}
