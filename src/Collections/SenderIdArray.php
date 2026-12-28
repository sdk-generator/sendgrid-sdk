<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SenderId;
use \TypedArray\TypedCollection;

final class SenderIdArray extends TypedCollection
{
    protected SenderId $type;
}
