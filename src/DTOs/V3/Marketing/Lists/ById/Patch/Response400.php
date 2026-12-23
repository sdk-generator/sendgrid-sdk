<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateMarketingListResponse400Errors;

final class Response400 extends DTO
{
    public UpdateMarketingListResponse400Errors $errors;
}
