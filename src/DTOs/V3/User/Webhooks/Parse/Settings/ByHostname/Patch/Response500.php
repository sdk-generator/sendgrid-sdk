<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateParseSettingResponse500Errors;

final class Response500 extends DTO
{
    public UpdateParseSettingResponse500Errors $errors;
}
