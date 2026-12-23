<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListApiKeyResponse500Errors;

final class Response500 extends DTO
{
    public ListApiKeyResponse500Errors $errors;
}
