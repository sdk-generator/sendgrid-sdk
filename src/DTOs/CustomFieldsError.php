<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomFieldsError extends DTO
{
    public string $error_id;

    public string $field;

    #[Required]
    public string $message;

    public string $parameter;
}
