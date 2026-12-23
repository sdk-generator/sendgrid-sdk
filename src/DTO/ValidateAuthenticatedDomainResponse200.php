<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ValidateAuthenticatedDomainResponse200 extends DTO
{
    public int $id;

    public bool $valid;

    public ValidateAuthenticatedDomainResponse200ValidationResults $validation_results;
}
