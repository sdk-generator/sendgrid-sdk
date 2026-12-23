<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Patch\Item;
use \TypedArray\TypedCollection;

final class UpdateRecipientBody extends TypedCollection
{
    protected Item $type;
}
