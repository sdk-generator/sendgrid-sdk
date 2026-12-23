<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetScheduledSendResponse500Errors;

final class Response500 extends DTO
{
    public GetScheduledSendResponse500Errors $errors;
}
