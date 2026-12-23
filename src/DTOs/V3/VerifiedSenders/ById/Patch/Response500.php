<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse500Errors;

final class Response500 extends DTO
{
    public UpdateVerifiedSenderResponse500Errors $errors;
}
