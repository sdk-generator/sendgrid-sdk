<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Verify\ByToken\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\VerifiedSenders\Verify\ByToken\Get\Response404\Errors;

final class Response404 extends DTO
{
    #[Required]
    public Errors $errors;
}
