<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListScheduledSendResponse500Errors;

final class ListScheduledSendResponse500 extends DTO
{
    public ListScheduledSendResponse500Errors $errors;
}
