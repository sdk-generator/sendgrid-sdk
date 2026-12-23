<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSenderResponse400Errors;

final class UpdateSenderResponse400 extends DTO
{
    public UpdateSenderResponse400Errors $errors;
}
