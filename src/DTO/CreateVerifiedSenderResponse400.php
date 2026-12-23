<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateVerifiedSenderResponse400Errors;

final class CreateVerifiedSenderResponse400 extends DTO
{
    #[Required]
    public CreateVerifiedSenderResponse400Errors $errors;
}
