<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse500Errors;

final class Response500 extends DTO
{
    public ListBouncePurgeResponse500Errors $errors;
}
