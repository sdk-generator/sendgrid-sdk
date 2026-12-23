<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\Search\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class SearchSingleSendResponse404Errors extends TypedCollection
{
    protected Item $type;
}
