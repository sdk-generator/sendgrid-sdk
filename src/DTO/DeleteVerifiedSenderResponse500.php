<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteVerifiedSenderResponse500Errors;

final class DeleteVerifiedSenderResponse500 extends DTO
{
    public DeleteVerifiedSenderResponse500Errors $errors;
}
