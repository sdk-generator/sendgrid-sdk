<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\EmailValidationErrorResponse\Errors;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $field;

    public stdClass $help;

    #[Required]
    public string $message;
}
