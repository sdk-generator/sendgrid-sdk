<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DuplicateSingleSendResponse500Errors;

final class DuplicateSingleSendResponse500 extends DTO
{
    public DuplicateSingleSendResponse500Errors $errors;
}
