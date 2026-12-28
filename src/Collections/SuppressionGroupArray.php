<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SuppressionGroup;
use \TypedArray\TypedCollection;

final class SuppressionGroupArray extends TypedCollection
{
    protected SuppressionGroup $type;
}
