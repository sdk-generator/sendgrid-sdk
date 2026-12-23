<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSegmentMcSegmentsResponse500Errors;

final class GetSegmentMcSegmentsResponse500 extends DTO
{
    #[Required]
    public GetSegmentMcSegmentsResponse500Errors $errors;
}
