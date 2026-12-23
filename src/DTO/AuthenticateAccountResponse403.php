<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse403Errors;

final class AuthenticateAccountResponse403 extends DTO
{
    public AuthenticateAccountResponse403Errors $errors;
}
