<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Mail\Send\Post\Content\Item;
use \TypedArray\TypedCollection;

final class SendMailBodyContent extends TypedCollection
{
    protected Item $type;
}
