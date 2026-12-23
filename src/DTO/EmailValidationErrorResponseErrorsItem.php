<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailValidationErrorResponseErrorsItem extends DTO
{
    public string $field;

    public stdClass $help;

    #[Required]
    public string $message;
}
