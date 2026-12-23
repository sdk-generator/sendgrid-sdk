<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateApiKeyNameResponse500Errors;

final class UpdateApiKeyNameResponse500 extends DTO
{
    public UpdateApiKeyNameResponse500Errors $errors;
}
