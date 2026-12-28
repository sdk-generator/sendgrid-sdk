<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Contactdb\Recipients;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Patch\Item;
use \TypedArray\TypedCollection;

final class Patch extends TypedCollection
{
    protected Item $type;
}
