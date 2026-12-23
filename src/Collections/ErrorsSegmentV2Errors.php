<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ErrorsSegmentV2ErrorsItem;
use \TypedArray\TypedCollection;

final class ErrorsSegmentV2Errors extends TypedCollection
{
    protected ErrorsSegmentV2ErrorsItem $type;
}
