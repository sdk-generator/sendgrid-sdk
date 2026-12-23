<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateScheduledSendResponse500Errors;

final class UpdateScheduledSendResponse500 extends DTO
{
    public UpdateScheduledSendResponse500Errors $errors;
}
