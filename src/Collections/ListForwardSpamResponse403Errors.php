<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class ListForwardSpamResponse403Errors extends TypedCollection
{
    protected Item $type;
}
