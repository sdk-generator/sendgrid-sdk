<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\Get;

use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSegmentMcSegmentsResponse200Results;

#[Schema('{"properties":{"results":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required, Items(min: 0)]
    public ListSegmentMcSegmentsResponse200Results $results;
}
