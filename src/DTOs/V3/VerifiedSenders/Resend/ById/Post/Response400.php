<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public ResendVerifiedSenderResponse400Errors $errors;
}
