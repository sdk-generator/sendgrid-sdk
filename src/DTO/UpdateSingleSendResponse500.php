<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSingleSendResponse500Errors;

final class UpdateSingleSendResponse500 extends DTO
{
    public UpdateSingleSendResponse500Errors $errors;
}
