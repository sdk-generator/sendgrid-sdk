<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse401Errors;

final class Response401 extends DTO
{
    public ListBouncePurgeResponse401Errors $errors;
}
