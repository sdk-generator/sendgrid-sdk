<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSingleSendResponse500Errors;

final class Response500 extends DTO
{
    public UpdateSingleSendResponse500Errors $errors;
}
