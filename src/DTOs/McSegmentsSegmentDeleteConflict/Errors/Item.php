<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\McSegmentsSegmentDeleteConflict\Errors;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSegmentsSegmentDeleteConflictErrorsItemResources;

final class Item extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $message;

    public McSegmentsSegmentDeleteConflictErrorsItemResources $resources;
}
