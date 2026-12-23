<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse400Errors $errors;
}
