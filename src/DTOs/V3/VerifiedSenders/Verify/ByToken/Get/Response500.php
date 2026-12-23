<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Verify\ByToken\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifySenderTokenResponse500Errors;

final class Response500 extends DTO
{
    public VerifySenderTokenResponse500Errors $errors;
}
