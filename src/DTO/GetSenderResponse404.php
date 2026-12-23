<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSenderResponse404Errors;

final class GetSenderResponse404 extends DTO
{
    public GetSenderResponse404Errors $errors;
}
