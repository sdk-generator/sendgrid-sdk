<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSenderResponse400Errors;

final class Response400 extends DTO
{
    public UpdateSenderResponse400Errors $errors;
}
