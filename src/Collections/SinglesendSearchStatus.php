<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\McSinglesendsItems;
use \TypedArray\TypedCollection;

final class SinglesendSearchStatus extends TypedCollection
{
    protected McSinglesendsItems $type;
}
