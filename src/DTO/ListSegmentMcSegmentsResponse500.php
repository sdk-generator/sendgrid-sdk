<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSegmentMcSegmentsResponse500Errors;

final class ListSegmentMcSegmentsResponse500 extends DTO
{
    #[Required]
    public ListSegmentMcSegmentsResponse500Errors $errors;
}
