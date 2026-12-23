<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSingleSendResponse404Errors;

final class Response404 extends DTO
{
    public DeleteScheduledSingleSendResponse404Errors $errors;
}
