<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public DeleteScheduledSingleSendResponse500Errors $errors;
}
