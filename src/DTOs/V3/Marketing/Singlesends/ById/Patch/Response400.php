<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSingleSendResponse400Errors;

final class Response400 extends DTO
{
    public UpdateSingleSendResponse400Errors $errors;
}
