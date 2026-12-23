<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateReverseDnsResponse404Errors;

final class ValidateReverseDnsResponse404 extends DTO
{
    #[Required]
    public ValidateReverseDnsResponse404Errors $errors;
}
