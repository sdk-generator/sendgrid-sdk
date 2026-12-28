<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\Sender;
use \TypedArray\TypedCollection;

final class SenderArray extends TypedCollection
{
    protected Sender $type;
}
