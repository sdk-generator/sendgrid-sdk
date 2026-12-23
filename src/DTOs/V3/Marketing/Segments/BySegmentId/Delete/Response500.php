<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSegmentMcSegmentsResponse500Errors;

final class Response500 extends DTO
{
    #[Required]
    public DeleteSegmentMcSegmentsResponse500Errors $errors;
}
