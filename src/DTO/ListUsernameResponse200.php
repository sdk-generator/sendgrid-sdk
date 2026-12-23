<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListUsernameResponse200 extends DTO
{
    #[Required]
    public int $user_id;

    #[Required]
    public string $username;
}
