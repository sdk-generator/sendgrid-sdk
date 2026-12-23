<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSingleSendResponse404Errors;

final class GetSingleSendResponse404 extends DTO
{
    public GetSingleSendResponse404Errors $errors;
}
