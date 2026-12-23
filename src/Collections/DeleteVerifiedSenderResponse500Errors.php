<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteVerifiedSenderResponse500Errors extends TypedCollection
{
    protected Item $type;
}
