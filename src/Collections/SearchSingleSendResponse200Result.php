<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SinglesendResponseShort;
use \TypedArray\TypedCollection;

final class SearchSingleSendResponse200Result extends TypedCollection
{
    protected SinglesendResponseShort $type;
}
