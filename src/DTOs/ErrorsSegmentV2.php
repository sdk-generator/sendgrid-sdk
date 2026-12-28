<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ErrorsSegmentV2\Errors;

final class ErrorsSegmentV2 extends DTO
{
    #[Required]
    public Errors $errors;
}
