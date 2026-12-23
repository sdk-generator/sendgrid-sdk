<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSenderResponse403Errors;

final class Response403 extends DTO
{
    public UpdateSenderResponse403Errors $errors;
}
