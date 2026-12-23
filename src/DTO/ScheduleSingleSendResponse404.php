<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScheduleSingleSendResponse404Errors;

final class ScheduleSingleSendResponse404 extends DTO
{
    public ScheduleSingleSendResponse404Errors $errors;
}
