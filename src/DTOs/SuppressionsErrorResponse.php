<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SuppressionsErrorResponse\Errors;

final class SuppressionsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
