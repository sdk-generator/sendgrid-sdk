<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public ListSingleSendResponse500Errors $errors;
}
