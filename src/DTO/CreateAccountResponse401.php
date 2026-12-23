<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse401Errors;

final class CreateAccountResponse401 extends DTO
{
    public CreateAccountResponse401Errors $errors;
}
