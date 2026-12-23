<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse404Errors;

final class DeleteVerifiedSenderResponse404 extends DTO
{
    #[Required]
    public DeleteVerifiedSenderResponse404Errors $errors;
}
