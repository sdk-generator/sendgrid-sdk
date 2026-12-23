<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse504Errors;

final class Response504 extends DTO
{
    public AuthenticateAccountResponse504Errors $errors;
}
