<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Whitelabel\Links\ById\Validate\Post\Response500\Errors;

final class Response500 extends DTO
{
    #[Required]
    public Errors $errors;
}
