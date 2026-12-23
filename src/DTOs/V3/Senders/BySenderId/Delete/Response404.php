<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSenderResponse404Errors;

final class Response404 extends DTO
{
    public DeleteSenderResponse404Errors $errors;
}
