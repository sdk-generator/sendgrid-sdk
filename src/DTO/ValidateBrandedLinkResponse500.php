<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateBrandedLinkResponse500Errors;

final class ValidateBrandedLinkResponse500 extends DTO
{
    #[Required]
    public ValidateBrandedLinkResponse500Errors $errors;
}
