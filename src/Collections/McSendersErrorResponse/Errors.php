<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McSendersErrorResponse;

use \SendGridSDK\DTOs\McSendersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
