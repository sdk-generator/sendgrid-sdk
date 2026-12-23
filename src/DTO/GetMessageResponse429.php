<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetMessageResponse429Errors;

final class GetMessageResponse429 extends DTO
{
    public GetMessageResponse429Errors $errors;
}
