<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\ByMsgId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse404Errors;

final class Response404 extends DTO
{
    public GetMessageResponse404Errors $errors;
}
