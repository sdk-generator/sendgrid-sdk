<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\Patch\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateSenderResponse400Errors extends TypedCollection
{
    protected Item $type;
}
