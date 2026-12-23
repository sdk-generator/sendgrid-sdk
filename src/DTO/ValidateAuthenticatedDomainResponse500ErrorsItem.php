<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateAuthenticatedDomainResponse500ErrorsItem extends DTO
{
    #[Required]
    public string $message;
}
