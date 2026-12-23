<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteVerifiedSenderResponse404Errors extends TypedCollection
{
    protected Item $type;
}
