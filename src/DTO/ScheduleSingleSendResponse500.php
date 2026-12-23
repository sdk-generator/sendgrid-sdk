<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScheduleSingleSendResponse500Errors;

final class ScheduleSingleSendResponse500 extends DTO
{
    public ScheduleSingleSendResponse500Errors $errors;
}
