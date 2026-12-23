<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateParseSettingResponse500Errors;

final class CreateParseSettingResponse500 extends DTO
{
    public CreateParseSettingResponse500Errors $errors;
}
