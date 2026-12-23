<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSingleSendResponse500Errors;

final class CreateSingleSendResponse500 extends DTO
{
    public CreateSingleSendResponse500Errors $errors;
}
