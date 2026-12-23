<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegments20SegmentDeleteConflictErrors;

final class McSegments20SegmentDeleteConflict extends DTO
{
    #[Required]
    public McSegments20SegmentDeleteConflictErrors $errors;
}
