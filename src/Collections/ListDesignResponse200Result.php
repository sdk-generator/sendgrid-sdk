<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DesignOutputSummary;
use \TypedArray\TypedCollection;

final class ListDesignResponse200Result extends TypedCollection
{
    protected DesignOutputSummary $type;
}
