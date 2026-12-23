<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSegmentMcSegmentsResponse500Errors;

final class DeleteSegmentMcSegmentsResponse500 extends DTO
{
    #[Required]
    public DeleteSegmentMcSegmentsResponse500Errors $errors;
}
