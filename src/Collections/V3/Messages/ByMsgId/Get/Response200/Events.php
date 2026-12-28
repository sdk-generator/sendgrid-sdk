<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Messages\ByMsgId\Get\Response200;

use \SendGridSDK\DTOs\V3\Messages\ByMsgId\Get\Response200\Events\Item;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected Item $type;
}
