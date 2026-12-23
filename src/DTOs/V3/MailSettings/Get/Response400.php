<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse400Errors;

final class Response400 extends DTO
{
    public ListMailSettingResponse400Errors $errors;
}
