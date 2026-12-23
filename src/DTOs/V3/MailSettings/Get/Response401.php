<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse401Errors;

final class Response401 extends DTO
{
    public ListMailSettingResponse401Errors $errors;
}
