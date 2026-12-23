<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Suppressions\ByEmail\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAsmSuppressionResponse200Suppressions;

final class Response200 extends DTO
{
    #[Required]
    public GetAsmSuppressionResponse200Suppressions $suppressions;
}
