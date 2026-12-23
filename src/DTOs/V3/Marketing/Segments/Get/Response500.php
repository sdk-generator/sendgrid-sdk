<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSegmentMcSegmentsResponse500Errors;

final class Response500 extends DTO
{
    #[Required]
    public ListSegmentMcSegmentsResponse500Errors $errors;
}
