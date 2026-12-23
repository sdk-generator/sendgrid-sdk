<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateParseSettingResponse500Errors;

final class UpdateParseSettingResponse500 extends DTO
{
    public UpdateParseSettingResponse500Errors $errors;
}
