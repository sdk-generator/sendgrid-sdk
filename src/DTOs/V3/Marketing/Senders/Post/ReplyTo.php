<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Senders\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReplyTo extends DTO
{
    #[Required]
    public string $email;

    public string $name;
}
