<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateAuthenticatedDomainResponse500Errors;

final class ValidateAuthenticatedDomainResponse500 extends DTO
{
    public ValidateAuthenticatedDomainResponse500Errors $errors;
}
