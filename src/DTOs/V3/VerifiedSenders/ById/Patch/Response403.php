<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse403Errors;

final class Response403 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse403Errors $errors;
}
