<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Username\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public int $user_id;

    #[Required]
    public string $username;
}
