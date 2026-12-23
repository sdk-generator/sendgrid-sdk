<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse500Errors;

final class Response500 extends DTO
{
    public DeleteVerifiedSenderResponse500Errors $errors;
}
