<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Marketing\Segments;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySegmentId extends UriParams
{
    #[Length(min: 36, max: 36)]
    public string $segment_id;
}
