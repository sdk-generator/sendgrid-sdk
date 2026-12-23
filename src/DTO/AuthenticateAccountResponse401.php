<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse401Errors;

final class AuthenticateAccountResponse401 extends DTO
{
    public AuthenticateAccountResponse401Errors $errors;
}
