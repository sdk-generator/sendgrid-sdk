<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResetSenderVerificationResponse400Errors;

final class ResetSenderVerificationResponse400 extends DTO
{
    public ResetSenderVerificationResponse400Errors $errors;
}
