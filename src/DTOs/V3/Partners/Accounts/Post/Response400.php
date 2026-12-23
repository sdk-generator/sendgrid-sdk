<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public CreateAccountResponse400Errors $errors;
}
