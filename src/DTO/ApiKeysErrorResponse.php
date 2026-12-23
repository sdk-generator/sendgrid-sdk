<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ApiKeysErrorResponseErrors;

final class ApiKeysErrorResponse extends DTO
{
    public ApiKeysErrorResponseErrors $errors;

    public string $id;
}
