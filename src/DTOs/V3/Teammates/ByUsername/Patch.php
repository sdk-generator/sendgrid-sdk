<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByUsername;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Patch extends DTO
{
    #[Required]
    public bool $is_admin;

    #[Required]
    public Strings $scopes;
}
