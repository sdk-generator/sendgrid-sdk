<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetApiKeyResponse200Result;

final class GetApiKeyResponse200 extends DTO
{
    public GetApiKeyResponse200Result $result;
}
