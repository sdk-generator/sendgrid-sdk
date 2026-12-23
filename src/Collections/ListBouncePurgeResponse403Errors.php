<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class ListBouncePurgeResponse403Errors extends TypedCollection
{
    protected Item $type;
}
