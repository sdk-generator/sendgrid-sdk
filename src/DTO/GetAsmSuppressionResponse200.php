<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAsmSuppressionResponse200Suppressions;

final class GetAsmSuppressionResponse200 extends DTO
{
    #[Required]
    public GetAsmSuppressionResponse200Suppressions $suppressions;
}
