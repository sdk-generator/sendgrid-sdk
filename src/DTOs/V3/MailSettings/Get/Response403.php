<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse403Errors;

final class Response403 extends DTO
{
    public ListMailSettingResponse403Errors $errors;
}
