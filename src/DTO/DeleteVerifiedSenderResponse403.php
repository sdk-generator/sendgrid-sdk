<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse403Errors;

final class DeleteVerifiedSenderResponse403 extends DTO
{
    public DeleteVerifiedSenderResponse403Errors $errors;
}
