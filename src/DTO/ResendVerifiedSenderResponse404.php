<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse404Errors;

final class ResendVerifiedSenderResponse404 extends DTO
{
    #[Required]
    public ResendVerifiedSenderResponse404Errors $errors;
}
