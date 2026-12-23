<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class DuplicateSingleSendResponse404Errors extends TypedCollection
{
    protected Item $type;
}
