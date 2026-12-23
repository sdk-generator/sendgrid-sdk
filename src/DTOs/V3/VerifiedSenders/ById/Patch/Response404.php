<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse404Errors $errors;
}
