<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbSegments;
use \TypedArray\TypedCollection;

final class ListSegmentResponse200Segments extends TypedCollection
{
    protected ContactdbSegments $type;
}
