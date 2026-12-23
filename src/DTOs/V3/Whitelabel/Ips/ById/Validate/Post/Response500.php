<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateReverseDnsResponse500Errors;

final class Response500 extends DTO
{
    #[Required]
    public ValidateReverseDnsResponse500Errors $errors;
}
