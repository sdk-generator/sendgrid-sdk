<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\MailSettings\Footer\Get\Response403\Errors;

final class Response403 extends DTO
{
    public Errors $errors;
}
