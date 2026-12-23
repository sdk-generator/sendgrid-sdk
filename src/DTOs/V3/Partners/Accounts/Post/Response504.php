<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse504Errors;

final class Response504 extends DTO
{
    public CreateAccountResponse504Errors $errors;
}
