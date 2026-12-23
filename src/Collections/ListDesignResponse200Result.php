<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\DesignOutputSummary;
use \TypedArray\TypedCollection;

final class ListDesignResponse200Result extends TypedCollection
{
    protected DesignOutputSummary $type;
}
