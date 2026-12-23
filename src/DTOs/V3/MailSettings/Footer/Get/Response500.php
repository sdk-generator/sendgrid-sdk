<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse500Errors;

final class Response500 extends DTO
{
    public ListFooterResponse500Errors $errors;
}
