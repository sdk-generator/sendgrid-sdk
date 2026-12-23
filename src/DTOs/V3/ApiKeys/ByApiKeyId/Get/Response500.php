<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetApiKeyResponse500Errors;

final class Response500 extends DTO
{
    public GetApiKeyResponse500Errors $errors;
}
