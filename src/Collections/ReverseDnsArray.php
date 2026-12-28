<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ReverseDns;
use \TypedArray\TypedCollection;

final class ReverseDnsArray extends TypedCollection
{
    protected ReverseDns $type;
}
