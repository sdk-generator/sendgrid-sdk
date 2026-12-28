<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SinglesendSearch;

use \SendGridSDK\Enums\McSinglesendsItems;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected McSinglesendsItems $type;
}
