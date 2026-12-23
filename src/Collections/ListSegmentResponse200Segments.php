<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbSegments;
use \TypedArray\TypedCollection;

final class ListSegmentResponse200Segments extends TypedCollection
{
    protected ContactdbSegments $type;
}
