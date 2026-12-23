<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetParseSettingResponse500Errors;

final class GetParseSettingResponse500 extends DTO
{
    public GetParseSettingResponse500Errors $errors;
}
