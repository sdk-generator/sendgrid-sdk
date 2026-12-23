<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse404Errors;

final class GetMessageResponse404 extends DTO
{
    public GetMessageResponse404Errors $errors;
}
