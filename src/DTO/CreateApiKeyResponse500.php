<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateApiKeyResponse500Errors;

final class CreateApiKeyResponse500 extends DTO
{
    public CreateApiKeyResponse500Errors $errors;
}
