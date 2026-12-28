<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\VerifiedSenders\ById\Patch\Response403\Errors;

final class Response403 extends DTO
{
    #[Required]
    public Errors $errors;
}
