<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSingleSendResponse500Errors;

final class DeleteScheduledSingleSendResponse500 extends DTO
{
    public DeleteScheduledSingleSendResponse500Errors $errors;
}
