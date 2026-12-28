<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Mail\Send\Post;

use \SendGridSDK\DTOs\V3\Mail\Send\Post\Personalizations\Item;
use \TypedArray\TypedCollection;

final class Personalizations extends TypedCollection
{
    protected Item $type;
}
