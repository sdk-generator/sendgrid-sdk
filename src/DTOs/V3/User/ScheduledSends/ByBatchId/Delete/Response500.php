<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSendResponse500Errors;

final class Response500 extends DTO
{
    public DeleteScheduledSendResponse500Errors $errors;
}
