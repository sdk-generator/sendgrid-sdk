<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SinglesendResponseShort;
use \TypedArray\TypedCollection;

final class ListSingleSendResponse200Result extends TypedCollection
{
    protected SinglesendResponseShort $type;
}
