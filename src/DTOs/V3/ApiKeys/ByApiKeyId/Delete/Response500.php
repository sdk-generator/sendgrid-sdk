<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteApiKeyResponse500Errors;

final class Response500 extends DTO
{
    public DeleteApiKeyResponse500Errors $errors;
}
