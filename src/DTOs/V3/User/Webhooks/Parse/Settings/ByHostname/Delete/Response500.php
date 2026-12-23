<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteParseSettingResponse500Errors;

final class Response500 extends DTO
{
    public DeleteParseSettingResponse500Errors $errors;
}
