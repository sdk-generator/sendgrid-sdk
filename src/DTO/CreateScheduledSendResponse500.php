<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateScheduledSendResponse500Errors;

final class CreateScheduledSendResponse500 extends DTO
{
    public CreateScheduledSendResponse500Errors $errors;
}
