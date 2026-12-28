<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EmailValidationErrorResponse\Errors;

final class EmailValidationErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
