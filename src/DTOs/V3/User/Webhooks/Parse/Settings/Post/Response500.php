<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateParseSettingResponse500Errors;

final class Response500 extends DTO
{
    public CreateParseSettingResponse500Errors $errors;
}
