<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ErrorsSegmentV2Errors;

final class ErrorsSegmentV2 extends DTO
{
    #[Required]
    public ErrorsSegmentV2Errors $errors;
}
