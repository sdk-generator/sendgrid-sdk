<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSingleSendResponse500Errors;

final class GetSingleSendResponse500 extends DTO
{
    public GetSingleSendResponse500Errors $errors;
}
