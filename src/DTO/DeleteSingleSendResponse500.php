<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendResponse500Errors;

final class DeleteSingleSendResponse500 extends DTO
{
    public DeleteSingleSendResponse500Errors $errors;
}
