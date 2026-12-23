<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SinglesendsResponseResultsItem;
use \TypedArray\TypedCollection;

final class SinglesendsResponseResults extends TypedCollection
{
    protected SinglesendsResponseResultsItem $type;
}
