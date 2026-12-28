<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Senders\BySenderId\Delete\Response403\Errors;

final class Response403 extends DTO
{
    public Errors $errors;
}
