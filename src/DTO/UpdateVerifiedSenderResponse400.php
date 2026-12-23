<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse400Errors;

final class UpdateVerifiedSenderResponse400 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse400Errors $errors;
}
