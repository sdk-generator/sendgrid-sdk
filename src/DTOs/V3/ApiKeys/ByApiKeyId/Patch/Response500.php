<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateApiKeyNameResponse500Errors;

final class Response500 extends DTO
{
    public UpdateApiKeyNameResponse500Errors $errors;
}
