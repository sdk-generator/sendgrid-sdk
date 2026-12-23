<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SenderReplyTo extends DTO
{
    #[Required]
    public string $email;

    public string $name;
}
