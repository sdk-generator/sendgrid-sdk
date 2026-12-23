<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Post\Item;
use \TypedArray\TypedCollection;

final class AddRecipientBody extends TypedCollection
{
    protected Item $type;
}
