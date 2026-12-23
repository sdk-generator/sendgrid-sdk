<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse500Errors;

final class AuthenticateAccountResponse500 extends DTO
{
    public AuthenticateAccountResponse500Errors $errors;
}
