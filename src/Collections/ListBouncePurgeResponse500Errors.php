<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListBouncePurgeResponse500Errors extends TypedCollection
{
    protected Item $type;
}
