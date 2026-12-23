<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListScheduledSendResponse500Errors;

final class Response500 extends DTO
{
    public ListScheduledSendResponse500Errors $errors;
}
