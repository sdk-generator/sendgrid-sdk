<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSenderResponse400Errors;

final class CreateSenderResponse400 extends DTO
{
    public CreateSenderResponse400Errors $errors;
}
