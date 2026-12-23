<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ReverseDns\Users;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $user_id;

    #[Required]
    public string $username;
}
