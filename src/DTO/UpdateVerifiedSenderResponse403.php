<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse403Errors;

final class UpdateVerifiedSenderResponse403 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse403Errors $errors;
}
