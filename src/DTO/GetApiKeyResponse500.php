<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetApiKeyResponse500Errors;

final class GetApiKeyResponse500 extends DTO
{
    public GetApiKeyResponse500Errors $errors;
}
