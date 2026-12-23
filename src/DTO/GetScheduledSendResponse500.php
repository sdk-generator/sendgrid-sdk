<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetScheduledSendResponse500Errors;

final class GetScheduledSendResponse500 extends DTO
{
    public GetScheduledSendResponse500Errors $errors;
}
