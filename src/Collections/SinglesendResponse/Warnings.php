<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SinglesendResponse;

use \SendGridSDK\DTOs\SinglesendResponse\Warnings\Item;
use \TypedArray\TypedCollection;

final class Warnings extends TypedCollection
{
    protected Item $type;
}
