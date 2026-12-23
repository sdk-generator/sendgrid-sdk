<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\Post\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class CreateSenderResponse400Errors extends TypedCollection
{
    protected Item $type;
}
