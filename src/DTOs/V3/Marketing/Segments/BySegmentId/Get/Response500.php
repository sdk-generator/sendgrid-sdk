<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSegmentMcSegmentsResponse500Errors;

final class Response500 extends DTO
{
    #[Required]
    public GetSegmentMcSegmentsResponse500Errors $errors;
}
