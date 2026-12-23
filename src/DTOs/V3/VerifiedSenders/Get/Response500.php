<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderResponse500Errors;

final class Response500 extends DTO
{
    public ListVerifiedSenderResponse500Errors $errors;
}
