<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBouncePurgeResponse404Errors;

final class Response404 extends DTO
{
    public ListBouncePurgeResponse404Errors $errors;
}
