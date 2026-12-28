<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Username\Put;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public string $username;
}
