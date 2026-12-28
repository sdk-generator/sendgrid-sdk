<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\Sender;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class From extends DTO
{
    #[Required]
    public string $email;

    #[Required]
    public string $name;
}
