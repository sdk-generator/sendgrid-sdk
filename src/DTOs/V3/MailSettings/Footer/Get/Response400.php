<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse400Errors;

final class Response400 extends DTO
{
    public ListFooterResponse400Errors $errors;
}
