<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SegmentSummary;
use \TypedArray\TypedCollection;

final class SegmentSummaryArray extends TypedCollection
{
    protected SegmentSummary $type;
}
