<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteApiKeyResponse500Errors;

final class DeleteApiKeyResponse500 extends DTO
{
    public DeleteApiKeyResponse500Errors $errors;
}
