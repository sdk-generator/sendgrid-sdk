<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSingleSendResponse404Errors;

final class Response404 extends DTO
{
    public GetSingleSendResponse404Errors $errors;
}
