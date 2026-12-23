<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse404Errors;

final class UpdateVerifiedSenderResponse404 extends DTO
{
    #[Required]
    public UpdateVerifiedSenderResponse404Errors $errors;
}
