<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Suppressions\GlobalModel\ByEmail\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public string $recipient_email;
}
