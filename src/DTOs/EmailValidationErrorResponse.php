<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EmailValidationErrorResponseErrors;

final class EmailValidationErrorResponse extends DTO
{
    public EmailValidationErrorResponseErrors $errors;

    public string $id;
}
