<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public ResendVerifiedSenderResponse404Errors $errors;
}
