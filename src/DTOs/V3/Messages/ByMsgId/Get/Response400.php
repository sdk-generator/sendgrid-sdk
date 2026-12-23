<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\ByMsgId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse400Errors;

final class Response400 extends DTO
{
    public GetMessageResponse400Errors $errors;
}
