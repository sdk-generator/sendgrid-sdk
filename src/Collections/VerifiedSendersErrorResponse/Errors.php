<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\VerifiedSendersErrorResponse;

use \SendGridSDK\DTOs\VerifiedSendersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
