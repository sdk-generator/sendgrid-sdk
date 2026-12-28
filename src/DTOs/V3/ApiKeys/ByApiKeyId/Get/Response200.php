<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ApiKeyScopesResponseArray;

final class Response200 extends DTO
{
    public ApiKeyScopesResponseArray $result;
}
