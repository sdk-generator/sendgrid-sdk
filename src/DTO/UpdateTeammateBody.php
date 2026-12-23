<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class UpdateTeammateBody extends DTO
{
    #[Required]
    public bool $is_admin;

    #[Required]
    public Strings $scopes;
}
