<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McSegmentsInUseResource;
use \TypedArray\TypedCollection;

final class McSegmentsInUseResourceArray extends TypedCollection
{
    protected McSegmentsInUseResource $type;
}
