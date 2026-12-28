<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Senders\BySenderId\ResendVerification\Post\Response400;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
