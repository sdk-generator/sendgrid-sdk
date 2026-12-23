<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse502Errors;

final class Response502 extends DTO
{
    public CreateAccountResponse502Errors $errors;
}
