<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\EnforcedTlsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class EnforcedTlsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
