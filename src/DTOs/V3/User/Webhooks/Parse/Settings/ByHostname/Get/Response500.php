<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetParseSettingResponse500Errors;

final class Response500 extends DTO
{
    public GetParseSettingResponse500Errors $errors;
}
