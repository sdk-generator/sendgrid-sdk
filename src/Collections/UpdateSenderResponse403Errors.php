<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\Patch\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateSenderResponse403Errors extends TypedCollection
{
    protected Item $type;
}
