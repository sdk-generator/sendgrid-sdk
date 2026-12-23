<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseSettingResponse200Result;

final class ListParseSettingResponse200 extends DTO
{
    public ListParseSettingResponse200Result $result;
}
