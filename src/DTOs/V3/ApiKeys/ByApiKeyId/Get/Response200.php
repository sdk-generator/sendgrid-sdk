<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetApiKeyResponse200Result;

final class Response200 extends DTO
{
    public GetApiKeyResponse200Result $result;
}
