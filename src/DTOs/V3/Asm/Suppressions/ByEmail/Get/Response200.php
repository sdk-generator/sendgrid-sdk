<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Asm\Suppressions\ByEmail\Get\Response200\Suppressions;

final class Response200 extends DTO
{
    #[Required]
    public Suppressions $suppressions;
}
