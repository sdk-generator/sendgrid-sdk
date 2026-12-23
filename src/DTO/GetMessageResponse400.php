<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse400Errors;

final class GetMessageResponse400 extends DTO
{
    public GetMessageResponse400Errors $errors;
}
