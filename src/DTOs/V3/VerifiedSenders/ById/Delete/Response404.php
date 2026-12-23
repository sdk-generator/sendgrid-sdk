<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse404Errors;

final class Response404 extends DTO
{
    #[Required]
    public DeleteVerifiedSenderResponse404Errors $errors;
}
