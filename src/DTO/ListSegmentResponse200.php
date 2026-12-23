<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSegmentResponse200Segments;

final class ListSegmentResponse200 extends DTO
{
    #[Required]
    public ListSegmentResponse200Segments $segments;
}
