<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Verify\ByToken\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifySenderTokenResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public VerifySenderTokenResponse404Errors $errors;
}
