<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteScheduledSingleSendResponse404Errors;

final class DeleteScheduledSingleSendResponse404 extends DTO
{
    public DeleteScheduledSingleSendResponse404Errors $errors;
}
