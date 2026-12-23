<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEnforcedTlsSettingResponse500Errors;

final class ListEnforcedTlsSettingResponse500 extends DTO
{
    public ListEnforcedTlsSettingResponse500Errors $errors;
}
