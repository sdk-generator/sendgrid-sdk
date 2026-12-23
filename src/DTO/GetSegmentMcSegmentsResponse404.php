<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSegmentMcSegmentsResponse404Errors;

final class GetSegmentMcSegmentsResponse404 extends DTO
{
    #[Required]
    public GetSegmentMcSegmentsResponse404Errors $errors;
}
