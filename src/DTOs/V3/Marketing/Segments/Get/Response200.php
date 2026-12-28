<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\Get;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SegmentSummaryArray;

final class Response200 extends DTO
{
    #[Required, Length(min: 0)]
    public SegmentSummaryArray $results;
}
