<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\Verify\ByToken\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class VerifySenderTokenResponse404Errors extends TypedCollection
{
    protected Item $type;
}
