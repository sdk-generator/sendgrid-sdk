<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SuppressionsErrorResponseErrors;

final class SuppressionsErrorResponse extends DTO
{
    public SuppressionsErrorResponseErrors $errors;

    public string $id;
}
