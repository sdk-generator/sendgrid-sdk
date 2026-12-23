<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class ListForwardBounceResponse400Errors extends TypedCollection
{
    protected Item $type;
}
