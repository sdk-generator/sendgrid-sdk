<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Contactdb\Recipients;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Post\Item;
use \TypedArray\TypedCollection;

final class Post extends TypedCollection
{
    protected Item $type;
}
