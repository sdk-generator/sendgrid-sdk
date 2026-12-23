<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountProvisioningErrorResponse extends DTO
{
    #[Required]
    public string $error_id;

    #[Required]
    public string $field;

    #[Required]
    public string $message;
}
