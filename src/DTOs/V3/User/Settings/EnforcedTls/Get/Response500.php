<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Settings\EnforcedTls\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListEnforcedTlsSettingResponse500Errors;

final class Response500 extends DTO
{
    public ListEnforcedTlsSettingResponse500Errors $errors;
}
