<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Password;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[Required]
    public string $new_password;

    #[Required]
    public string $old_password;
}
