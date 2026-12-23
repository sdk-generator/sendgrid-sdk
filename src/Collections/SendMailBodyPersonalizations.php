<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Mail\Send\Post\Personalizations\Item;
use \TypedArray\TypedCollection;

final class SendMailBodyPersonalizations extends TypedCollection
{
    protected Item $type;
}
