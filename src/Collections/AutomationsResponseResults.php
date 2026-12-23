<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AutomationsResponseResultsItem;
use \TypedArray\TypedCollection;

final class AutomationsResponseResults extends TypedCollection
{
    protected AutomationsResponseResultsItem $type;
}
