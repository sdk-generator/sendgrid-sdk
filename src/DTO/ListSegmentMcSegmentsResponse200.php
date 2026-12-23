<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSegmentMcSegmentsResponse200Results;

#[Schema('{"properties":{"results":{"uniqueItems":true}}}')]
final class ListSegmentMcSegmentsResponse200 extends DTO
{
    #[Required, Items(min: 0)]
    public ListSegmentMcSegmentsResponse200Results $results;
}
