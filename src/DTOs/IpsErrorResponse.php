<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpsErrorResponse\Errors;

final class IpsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
