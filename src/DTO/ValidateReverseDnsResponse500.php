<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateReverseDnsResponse500Errors;

final class ValidateReverseDnsResponse500 extends DTO
{
    #[Required]
    public ValidateReverseDnsResponse500Errors $errors;
}
