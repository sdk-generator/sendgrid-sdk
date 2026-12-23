<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResetSenderVerificationResponse404Errors;

final class ResetSenderVerificationResponse404 extends DTO
{
    public ResetSenderVerificationResponse404Errors $errors;
}
