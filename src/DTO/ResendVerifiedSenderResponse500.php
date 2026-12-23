<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse500Errors;

final class ResendVerifiedSenderResponse500 extends DTO
{
    public ResendVerifiedSenderResponse500Errors $errors;
}
