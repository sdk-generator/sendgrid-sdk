<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Footer\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListFooterResponse401Errors;

final class Response401 extends DTO
{
    public ListFooterResponse401Errors $errors;
}
