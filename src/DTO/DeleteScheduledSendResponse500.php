<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSendResponse500Errors;

final class DeleteScheduledSendResponse500 extends DTO
{
    public DeleteScheduledSendResponse500Errors $errors;
}
