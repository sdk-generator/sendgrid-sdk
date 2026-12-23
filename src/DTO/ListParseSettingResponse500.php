<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseSettingResponse500Errors;

final class ListParseSettingResponse500 extends DTO
{
    public ListParseSettingResponse500Errors $errors;
}
