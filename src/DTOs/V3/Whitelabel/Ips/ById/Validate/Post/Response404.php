<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValidateReverseDnsResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public ValidateReverseDnsResponse404Errors $errors;
}
