<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse403Errors;

final class Response403 extends DTO
{
    public ListBouncePurgeResponse403Errors $errors;
}
