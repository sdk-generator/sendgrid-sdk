<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ValidateAuthenticatedDomainResponse200ValidationResultsDkim2 extends DTO
{
    public ?string $reason;

    public bool $valid;
}
