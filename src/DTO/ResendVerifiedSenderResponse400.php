<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse400Errors;

final class ResendVerifiedSenderResponse400 extends DTO
{
    #[Required]
    public ResendVerifiedSenderResponse400Errors $errors;
}
