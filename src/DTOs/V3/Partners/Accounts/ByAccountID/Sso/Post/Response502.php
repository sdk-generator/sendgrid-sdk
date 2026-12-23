<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse502Errors;

final class Response502 extends DTO
{
    public AuthenticateAccountResponse502Errors $errors;
}
