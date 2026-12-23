<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateApiKeyResponse500Errors;

final class Response500 extends DTO
{
    public UpdateApiKeyResponse500Errors $errors;
}
