<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Messages\ByMsgId\Get\Response200\Events\Item;
use \TypedArray\TypedCollection;

final class GetMessageResponse200Events extends TypedCollection
{
    protected Item $type;
}
