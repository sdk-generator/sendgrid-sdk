<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbSegmentsConditions;
use \TypedArray\TypedCollection;

final class UpdateSegmentBodyConditions extends TypedCollection
{
    protected ContactdbSegmentsConditions $type;
}
