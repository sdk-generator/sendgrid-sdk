<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListApiKeyResponse200Result;

final class Response200 extends DTO
{
    public ListApiKeyResponse200Result $result;
}
