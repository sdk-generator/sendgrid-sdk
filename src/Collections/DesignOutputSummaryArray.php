<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\DesignOutputSummary;
use \TypedArray\TypedCollection;

final class DesignOutputSummaryArray extends TypedCollection
{
    protected DesignOutputSummary $type;
}
