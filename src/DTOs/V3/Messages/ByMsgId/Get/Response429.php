<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\ByMsgId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse429Errors;

final class Response429 extends DTO
{
    public GetMessageResponse429Errors $errors;
}
