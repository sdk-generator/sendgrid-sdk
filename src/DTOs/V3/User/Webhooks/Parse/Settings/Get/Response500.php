<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseSettingResponse500Errors;

final class Response500 extends DTO
{
    public ListParseSettingResponse500Errors $errors;
}
