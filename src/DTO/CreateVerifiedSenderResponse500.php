<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateVerifiedSenderResponse500Errors;

final class CreateVerifiedSenderResponse500 extends DTO
{
    public CreateVerifiedSenderResponse500Errors $errors;
}
