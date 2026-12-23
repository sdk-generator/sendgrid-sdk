<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse404Errors;

final class Response404 extends DTO
{
    public AuthenticateAccountResponse404Errors $errors;
}
