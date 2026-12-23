<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse403Errors;

final class Response403 extends DTO
{
    public DeleteVerifiedSenderResponse403Errors $errors;
}
