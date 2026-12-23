<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateApiKeyResponse500Errors;

final class UpdateApiKeyResponse500 extends DTO
{
    public UpdateApiKeyResponse500Errors $errors;
}
