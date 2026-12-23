<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdatePasswordBody extends DTO
{
    #[Required]
    public string $new_password;

    #[Required]
    public string $old_password;
}
