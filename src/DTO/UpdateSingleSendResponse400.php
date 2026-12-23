<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSingleSendResponse400Errors;

final class UpdateSingleSendResponse400 extends DTO
{
    public UpdateSingleSendResponse400Errors $errors;
}
