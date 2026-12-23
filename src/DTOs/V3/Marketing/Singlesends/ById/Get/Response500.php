<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public GetSingleSendResponse500Errors $errors;
}
