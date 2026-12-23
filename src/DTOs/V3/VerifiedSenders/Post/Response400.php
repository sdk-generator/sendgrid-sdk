<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateVerifiedSenderResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public CreateVerifiedSenderResponse400Errors $errors;
}
