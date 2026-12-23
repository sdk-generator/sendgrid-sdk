<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSingleSendResponse400Errors;

final class CreateSingleSendResponse400 extends DTO
{
    public CreateSingleSendResponse400Errors $errors;
}
