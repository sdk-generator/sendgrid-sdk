<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse403Errors;

final class Response403 extends DTO
{
    public ListFooterResponse403Errors $errors;
}
