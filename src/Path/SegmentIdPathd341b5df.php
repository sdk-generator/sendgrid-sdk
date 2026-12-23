<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class SegmentIdPathd341b5df extends UriParams
{
    #[Required, Length(min: 36, max: 36)]
    public string $segment_id;
}
