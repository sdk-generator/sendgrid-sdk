<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SinglesendResponseShort;
use \TypedArray\TypedCollection;

final class SearchSingleSendResponse200Result extends TypedCollection
{
    protected SinglesendResponseShort $type;
}
