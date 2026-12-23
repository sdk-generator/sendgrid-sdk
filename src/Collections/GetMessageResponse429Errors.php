<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Messages\ByMsgId\Get\Response429\Errors\Item;
use \TypedArray\TypedCollection;

final class GetMessageResponse429Errors extends TypedCollection
{
    protected Item $type;
}
