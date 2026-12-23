<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSenderResponse403Errors;

final class Response403 extends DTO
{
    public DeleteSenderResponse403Errors $errors;
}
