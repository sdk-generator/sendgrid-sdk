<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\McSegments20SegmentDeleteConflict\Errors;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegments20SegmentDeleteConflictErrorsItemResources;

final class Item extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $message;

    public McSegments20SegmentDeleteConflictErrorsItemResources $resources;
}
