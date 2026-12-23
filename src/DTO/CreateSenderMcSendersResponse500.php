<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSenderMcSendersResponse500Errors;

final class CreateSenderMcSendersResponse500 extends DTO
{
    public CreateSenderMcSendersResponse500Errors $errors;
}
