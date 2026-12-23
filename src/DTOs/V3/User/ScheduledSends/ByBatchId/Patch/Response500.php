<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateScheduledSendResponse500Errors;

final class Response500 extends DTO
{
    public UpdateScheduledSendResponse500Errors $errors;
}
