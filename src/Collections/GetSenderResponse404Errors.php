<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class GetSenderResponse404Errors extends TypedCollection
{
    protected Item $type;
}
