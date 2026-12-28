<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegmentsSegmentDeleteConflict\Errors;

final class McSegmentsSegmentDeleteConflict extends DTO
{
    #[Required]
    public Errors $errors;
}
