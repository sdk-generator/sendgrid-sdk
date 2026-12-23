<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEnforcedTlsSettingResponse500Errors;

final class UpdateEnforcedTlsSettingResponse500 extends DTO
{
    public UpdateEnforcedTlsSettingResponse500Errors $errors;
}
