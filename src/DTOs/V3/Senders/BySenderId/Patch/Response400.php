<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Senders\BySenderId\Patch\Response400\Errors;

final class Response400 extends DTO
{
    public Errors $errors;
}
