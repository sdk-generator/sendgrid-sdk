<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateVerifiedSenderResponse500Errors;

final class UpdateVerifiedSenderResponse500 extends DTO
{
    public UpdateVerifiedSenderResponse500Errors $errors;
}
