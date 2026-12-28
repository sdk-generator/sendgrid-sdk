<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegments20SegmentDeleteConflict\Errors;

final class McSegments20SegmentDeleteConflict extends DTO
{
    #[Required]
    public Errors $errors;
}
