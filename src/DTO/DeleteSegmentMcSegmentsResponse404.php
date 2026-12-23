<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSegmentMcSegmentsResponse404Errors;

final class DeleteSegmentMcSegmentsResponse404 extends DTO
{
    #[Required]
    public DeleteSegmentMcSegmentsResponse404Errors $errors;
}
