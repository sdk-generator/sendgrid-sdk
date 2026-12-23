<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\ById\Patch\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateVerifiedSenderResponse403Errors extends TypedCollection
{
    protected Item $type;
}
