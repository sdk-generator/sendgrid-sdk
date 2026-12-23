<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\VerifiedSendersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class VerifiedSendersErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
