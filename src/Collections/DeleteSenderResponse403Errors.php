<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\Delete\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteSenderResponse403Errors extends TypedCollection
{
    protected Item $type;
}
