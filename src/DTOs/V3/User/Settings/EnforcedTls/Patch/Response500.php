<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Settings\EnforcedTls\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEnforcedTlsSettingResponse500Errors;

final class Response500 extends DTO
{
    public UpdateEnforcedTlsSettingResponse500Errors $errors;
}
