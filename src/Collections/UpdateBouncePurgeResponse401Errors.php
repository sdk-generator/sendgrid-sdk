<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateBouncePurgeResponse401Errors extends TypedCollection
{
    protected Item $type;
}
