<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McSegmentsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class McSegmentsErrorResponseErrors extends TypedCollection
{
    protected McSegmentsErrorResponseErrorsItem $type;
}
