<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ApiKeysErrorResponse\Errors;

final class ApiKeysErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
